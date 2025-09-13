<?php

namespace App\Controllers;

use App\Models\DocumentModel;
use CodeIgniter\Files\File;
use Smalot\PdfParser\Parser;

class Documents extends BaseController
{
    protected $documentModel;
    protected $helpers = ['form'];

    public function __construct()
    {
        $this->documentModel = new DocumentModel();
    }

    public function index()
    {
        $data = [
            'documents' => $this->documentModel->findAll(),
            'title' => 'Document Management System'
        ];

        return view('documents/index', $data);
    }

    public function new()
    {
        $data = [
            'title' => 'Upload New Document'
        ];

        return view('documents/upload', $data);
    }

    public function upload()
    {
        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'document' => [
                'uploaded[document]',
                'mime_in[document,application/pdf,text/plain]',
                'max_size[document,10240]', // 10MB max size
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('document');

        if (!$file->isValid()) {
            return redirect()->back()->withInput()->with('error', 'The file is not valid');
        }

        $newName = $file->getRandomName();
        $file->move(WRITEPATH . 'uploads/documents', $newName);

        $data = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'filename' => $file->getClientName(),
            'filepath' => 'uploads/documents/' . $newName,
            'filetype' => $file->getClientMimeType(),
            'filesize' => $file->getSize(),
        ];

        $this->documentModel->insert($data);

        return redirect()->to('/documents')->with('message', 'Document uploaded successfully');
    }

    public function download($id = null)
    {
        $document = $this->documentModel->find($id);
        
        if ($document) {
            $path = WRITEPATH . $document['filepath'];
            $file = new File($path);
            
            if (!$file->isFile()) {
                return redirect()->back()->with('error', 'File not found');
            }
            
            return $this->response->download($path, null)->setFileName($document['filename']);
        }
        
        return redirect()->back()->with('error', 'Document not found');
    }

    public function delete($id = null)
    {
        $document = $this->documentModel->find($id);
        
        if ($document) {
            // Delete the file
            $path = WRITEPATH . $document['filepath'];
            if (file_exists($path)) {
                unlink($path);
            }
            
            // Delete the database record
            $this->documentModel->delete($id);
            
            return redirect()->to('/documents')->with('message', 'Document deleted successfully');
        }
        
        return redirect()->to('/documents')->with('error', 'Document not found');
    }
    
    public function view($id = null)
    {
        $document = $this->documentModel->find($id);
        
        if (!$document) {
            return redirect()->to('/documents')->with('error', 'Document not found');
        }
        
        $path = WRITEPATH . $document['filepath'];
        
        if (!file_exists($path)) {
            return redirect()->to('/documents')->with('error', 'File not found');
        }
        
        $pages = [];
        $currentPage = $this->request->getGet('page') ?? 1;
        
        // Handle different file types
        if ($document['filetype'] == 'application/pdf') {
            // For PDF files, we'll extract text from each page
            try {
                // Check if PdfParser is available
                if (!class_exists('\Smalot\PdfParser\Parser')) {
                    // If not available, just show a message
                    $data = [
                        'document' => $document,
                        'content' => 'PDF parsing requires the Smalot\PdfParser library. Please install it using composer.',
                        'currentPage' => 1,
                        'totalPages' => 1,
                        'title' => 'View Document: ' . $document['title']
                    ];
                    return view('documents/viewer', $data);
                }
                
                $parser = new Parser();
                $pdf = $parser->parseFile($path);
                $pdfPages = $pdf->getPages();
                
                foreach ($pdfPages as $index => $page) {
                    $pages[] = $page->getText();
                }
                
                if (empty($pages)) {
                    $pages[] = 'No text content could be extracted from this PDF.';
                }
            } catch (\Exception $e) {
                $pages[] = 'Error parsing PDF: ' . $e->getMessage();
            }
        } else if ($document['filetype'] == 'text/plain') {
            // For text files, we'll split by a reasonable number of lines per page
            $content = file_get_contents($path);
            $lines = explode("\n", $content);
            $linesPerPage = 40; // Adjust as needed
            
            $pageContent = [];
            foreach ($lines as $i => $line) {
                $pageIndex = floor($i / $linesPerPage);
                if (!isset($pageContent[$pageIndex])) {
                    $pageContent[$pageIndex] = '';
                }
                $pageContent[$pageIndex] .= $line . "\n";
            }
            
            $pages = $pageContent;
            
            if (empty($pages)) {
                $pages[] = 'This text file is empty.';
            }
        } else {
            // Unsupported file type
            $pages[] = 'This file type (' . $document['filetype'] . ') is not supported for viewing.';
        }
        
        // Ensure current page is valid
        $totalPages = count($pages);
        if ($currentPage < 1) {
            $currentPage = 1;
        } else if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }
        
        // Get content for the current page (array is 0-indexed)
        $content = $pages[$currentPage - 1] ?? 'Page not available';
        
        $data = [
            'document' => $document,
            'content' => $content,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'title' => 'View Document: ' . $document['title']
        ];
        
        return view('documents/viewer', $data);
    }
}
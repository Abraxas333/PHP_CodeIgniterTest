
<?php 
defined('BASEPATH') OR exit('No direct script access allowed');


class Project_controller extends CI_Controller {

// SAVE TO DB THROUGH WEB INTERFACE
  public function index() {
    $this->load->model('Project_model');
    $data['projectData'] = $this->Project_model->getProjectDetails(); 
    $this->load->view('frontend_view', $data);
  }


  public function store() {
    $data = [
        'name' => $this->input->post('name'), 
        'budget' => $this->input->post('budget')
    ];
    
    $this->Project_model->store_input($data);
    redirect('/project_controller');
}

//IMPORT TO DB FROM CSV
  public function import() {
    
    if ($_FILES['file']['error'] === UPLOAD_ERR_NO_FILE) {
        $this->session->set_flashdata('ERROR', 'no file was uploaded.');
        redirect('project_controller');
        return;
        }

    if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        $this->session->set_flashdata('ERROR', 'Error while uploading file.');
        redirect('project_controller');
        return;
    }

    $tmp_name = $_FILES['file']['tmp_name'];

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime  = finfo_file($finfo, $tmp_name);
    finfo_close($finfo);

    $allowed_mimes = [
        'text/plain',
        'text/csv',
        'application/vnd.ms-excel',
    ];

    if (!in_array($mime, $allowed_mimes, true)) {
        $this->session->set_flashdata('ERROR', "file is not of type csv (found: $mime)");
        redirect('project_controller');
        return;
    }

    $success = $this->Project_model->save_import($tmp_name);
        if (!$success) {
            $this->session->set_flashdata('ERROR', 'Failed to read or import csv file.');
            redirect('project_controller');
            return;
        }
    $this->session->set_flashdata('SUCCESS', 'CSV file imported successfully.');
    redirect('/project_controller');

}
 
// EXPORT TO CSV FROM DB
  public function export() {
    $filename = 'projects.csv';

    header("Content-Disposition: attachment; filename=\"$filename\"");
    header("Content-Type: text/csv; charset=utf-8");
   
    $projectData = $this->Project_model->getProjectDetails();
    $file = fopen('php://output', 'w');
    
    $header = array("Name", "Budget", "Status");
    fputcsv($file, $header);

    foreach($projectData as $key =>$line) {
        fputcsv($file, $line);
    }

    fclose($file);
    exit;
  }
}
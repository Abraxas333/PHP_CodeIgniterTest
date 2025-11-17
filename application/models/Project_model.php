
<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Project_model extends CI_Model {


    public function store_input(array $data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = NULL;
        $this->db->insert('projects', $data);
    }

    public function getProjectDetails() {
        
        $response = array();
        
        $this->db->select('name,budget,status');
        $query = $this->db->get('projects');
        $response = $query->result_array();

        return $response;
 
    }


    public function save_import($tmp_name) {
        
        $file = fopen($tmp_name, "r");
        if (!$file) {
            return false;
        }

        fgetcsv($file, 1000, ',');
        $time = date('Y-m-d H:i:s');

        while(($row = fgetcsv($file, 1000, ',')) !== FALSE) {
            
            
            $data = ['name' => $row[0], 'budget' => $row[1], 'status' => $row[2], 'created_at' => $time, 'updated_at' => NULL];
            $this->db->insert('projects', $data);
        }

        fclose($file);
        return true;

    }
    
}



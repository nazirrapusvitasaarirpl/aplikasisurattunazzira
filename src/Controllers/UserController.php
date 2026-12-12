<?php
require_once 'src/Models/User.php';
class UserController {
    private $pdo; private $model;
    public function __construct($pdo){ $this->pdo=$pdo; $this->model=new User($pdo); }
    public function index(){ auth_check(); $data=$this->model->all(); include 'views/User/index.php'; }
    public function create(){
        auth_check();
        if($_SERVER['REQUEST_METHOD']=='POST'){
            $foto = '';
            if(!empty($_FILES['foto']['name'])){ $foto=$_FILES['foto']['name']; move_uploaded_file($_FILES['foto']['tmp_name'],'assets/images/user/'.$foto); }
            $_POST['foto']=$foto; $this->model->create($_POST);
            header('Location: '.base_url('index.php?page=user')); exit;
        }
        include 'views/User/create.php';
    }
    public function edit($id){
        auth_check(); $row=$this->model->find($id);
        if($_SERVER['REQUEST_METHOD']=='POST'){ $this->model->update($id,$_POST); header('Location: '.base_url('index.php?page=user')); exit; }
        include 'views/User/edit.php';
    }
    public function show($id){ auth_check(); $row=$this->model->find($id); include 'views/User/show.php'; }
    public function delete($id){ auth_check(); $this->model->delete($id); header('Location: '.base_url('index.php?page=user')); exit; }
}
?>
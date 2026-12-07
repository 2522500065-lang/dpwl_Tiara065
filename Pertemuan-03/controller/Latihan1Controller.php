<?php
//require_once 'model/Latihan1Model.php';
class Latihan1Controller 
{
    public function index()
    {
        $model = new Latihan1Model();
        $datasmhs = $model->getAllMhs();
        require_once './view/latihan1view.php';
    }
}
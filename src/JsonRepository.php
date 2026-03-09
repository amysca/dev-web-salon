<?php

class JsonRepository {

    private $file;

    public function __construct($file){
        $this->file = $file;

        if(!file_exists($file)){
            file_put_contents($file, json_encode([]));
        }
    }

    private function read(){
        $data = file_get_contents($this->file);
        return json_decode($data, true);
    }

    private function write($data){
        file_put_contents($this->file, json_encode($data, JSON_PRETTY_PRINT));
    }

    public function all(){
        return $this->read();
    }

    public function find($id){
        foreach($this->read() as $item){
            if($item['id'] == $id){
                return $item;
            }
        }
        return null;
    }

    public function add($item){
        $data = $this->read();

        $ids = array_column($data,'id');
        $item['id'] = $ids ? max($ids)+1 : 1;

        $data[] = $item;
        $this->write($data);

        return $item;
    }

    public function delete($id){
        $data = $this->read();

        $data = array_filter($data, fn($item) => $item['id'] != $id);

        $this->write(array_values($data));
    }
}
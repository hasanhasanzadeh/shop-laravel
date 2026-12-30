<?php
namespace App\Services\Repo;
interface InterfaceRepo{
    public function getAll(array $filter=[]);

    public function create(array $data);
    public function update(array $data,$id);
    public function delete($id);
    public function find($id);

    public function destroy($id);
    public function restore($id);
}

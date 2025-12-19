<?php

namespace App\Livewire;

use App\Models\Good;
use App\Models\Menu;
use Exception;
use Livewire\Component;

class Home extends Component
{
    public $modal = false;
    public $action = 'Buat';
    public $menu = [
        'id' => null,
        'name' => '',
        'resep' => ''
    ];
   
    public function create(){
        $this->action = 'Buat';
        $this->menu = [
        'id' => null,
        'name' => '',
        'resep' => ''
    ];
    }

    public function save(){
        Menu::updateOrCreate([
            'id' => $this->menu['id']
        ],[
            'name' => $this->menu['name'],
            'id_category' => $this->menu['id_category'],
            'resep' => $this->menu['resep'],
        ]);

        return $this->redirect('/home');
    }

    public function delete($id){
        try{
        Menu::find($id)->delete();
        Good::where('id_menu',$id)->delete();
        session()->flash('status', 'Success delete');
        return $this->refresh('/home');
        }catch(Exception $e){

        }

    }

    public function setEdit($id){
        $this->action = 'Update';
        $this->menu = Menu::find($id)->toArray();

    }

    public function render()
    {
        return view('livewire.home',[
            'menus' => Menu::all()
        ]);
    }
}

<div class="py-5">
    <div class="row container">
        <div class="col-5">
            <div class="">
                <button type="button" wire:click="create" class="btn btn-primary">Buat Menu</button>
                <table class="table table-striped">
                 <thead>
                     <th>Nama</th>
                     <th>Categori</th>
                     <th>Action</th>
                 </thead>
                 <tbody>
                     @foreach ($menus as $menu)
                     <tr>
                         <td>{{ $menu->name }}</td>
                         <td>{{ $menu->id_category }}</td>
                         <td>
                            <button type="button" wire:click="setEdit({{$menu->id}})" class="btn btn-success">edit</button>
                            <button type="button" 
                            wire:click="delete({{$menu->id}})" 
                            wire:confirm="Are you sure you want to delete this menu?"
                            class="btn btn-danger">delete</button>
                         </td>
                     </tr>
                     @endforeach
                 </tbody>
                </table>
            </div>

        </div>
        <div class="col-4">
            <div class="">
                <div wire:text="action"></div>

                <form wire:submit="save">
                    <label for="">Menu</label>
                    <input class="form-control" type="text" wire:model="menu.id" hidden>
                    <input class="form-control" type="text" wire:model="menu.name">
                    <label for="">Categori</label>
                    <input class="form-control" type="text" wire:model="menu.id_category">

                    <label for="">Resep</label>
                    <textarea class="form-control" wire:model="menu.resep" cols="30" rows="10"></textarea>

                    
                
                    <button class="btn btn-success" type="submit">Save</button>
                </form>
            </div>

        </div>
    </div>

</div>

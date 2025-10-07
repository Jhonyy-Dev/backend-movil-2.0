<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Service\ImagenService;

class EditProfile extends Page 
{   
    public $user;

    public $name;
    public $telefono;
    public $direccion;
    public $fecha_nacimiento;
    public $imagen_url;
    
    
    protected string $view = 'filament.pages.edit-profile';

    protected static bool $shouldRegisterNavigation = false;

    public static function getLabel(): string
    {
        return 'Edit Profile';
    }

    public function mount(): void
    {
        $user = auth()->user();
        $this->name = $user->name;
        $this->telefono = $user->telefono;
        $this->direccion = $user->direccion;
        $this->fecha_nacimiento = $user->fecha_nacimiento;
        $this->imagen_url = $user->imagen_url;
        $this->user = $user;
    }
 
    public function save(): void
    {
        $this->user->imagen_url = ImagenService::actualizarImagen( $this->imagen_url , $this->user->imagen_url, 'usuarios');


        $this->user->update([
            'name' => $this->name,
            'telefono' => $this->telefono,
            'direccion' => $this->direccion,
            'fecha_nacimiento' => $this->fecha_nacimiento,
            'imagen_url' => $this->user->imagen_url,
        ]);
    
        $this->dispatch('notify', 'Perfil actualizado con éxito');
    }


}

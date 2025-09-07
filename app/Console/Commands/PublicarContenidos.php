<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Contenido;

class PublicarContenidos extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'contenidos:publicar {ids?*}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cambiar contenidos a estado publicado';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $ids = $this->argument('ids');
        
        if (empty($ids)) {
            // Publicar todos los contenidos
            $updated = Contenido::where('estado', 'borrador')->update(['estado' => 'publicado']);
            $this->info("Se publicaron {$updated} contenidos.");
        } else {
            // Publicar contenidos específicos
            $updated = Contenido::whereIn('id', $ids)->update(['estado' => 'publicado']);
            $this->info("Se publicaron {$updated} contenidos con IDs: " . implode(', ', $ids));
        }
        
        return 0;
    }
}

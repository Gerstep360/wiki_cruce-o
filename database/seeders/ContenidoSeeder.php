<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Contenido;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ContenidoSeeder extends Seeder
{
    public function run(): void
    {

        $admin = User::where('role', 'admin')->first();

if (!$admin) {
    throw new \Exception('No existe un usuario con rol admin. Ejecuta primero UserSeeder.');
}
        // 2) Helper para obtener ID de categoría por nombre
        $cat = fn(string $nombre) => Categoria::firstOrCreate(['nombre' => $nombre])->id;

        $items = [
            // Misiones jesuíticas de Chiquitos (San Javier / Concepción)
            [
                'categoria'   => 'Arquitectura Colonial',
                'titulo'      => 'Misiones Jesuíticas de Chiquitos (San Javier / Concepción)',
                'resumen'     => 'Conjunto misional barroco en Santa Cruz, Patrimonio Mundial UNESCO (1990).',
                'cuerpo'      => '<p>Las <strong>Misiones Jesuíticas de Chiquitos</strong> en Santa Cruz (San Javier, Concepción, San Miguel, San Rafael, Santa Ana y San José) fueron declaradas <em>Patrimonio Mundial</em> en 1990 por su excepcional arquitectura de inspiración barroca adaptada al contexto chiquitano.</p><p>Templos como San Javier y Concepción conservan tallas en madera, retablos y una organización urbana misional única en la región.</p>',
                'portada_url' => 'https://commons.wikimedia.org/wiki/File:San_Javier_church.JPG',
                'estado'      => 'publicado',
            ],

            // Carnaval cruceño
            [
                'categoria'   => 'Tradiciones Folclóricas',
                'titulo'      => 'Carnaval de Santa Cruz de la Sierra',
                'resumen'     => 'La Fiesta Grande de los Cruceños: corso, comparsas y reinas, una de las celebraciones más importantes de Bolivia.',
                'cuerpo'      => '<p>El <strong>Carnaval cruceño</strong> se celebra desde el siglo XVI y hoy congrega a comparsas en el tradicional <em>corso</em>, coronación de reinas y juegos populares. Es reconocido como una de las fiestas más importantes del país.</p>',
                'portada_url' => 'https://commons.wikimedia.org/wiki/File:Carnaval_cruce%C3%B1o.jpg',
                'estado'      => 'publicado',
            ],

            // Majadito
            [
                'categoria'   => 'Gastronomía Cruceña',
                'titulo'      => 'Majadito cruceño',
                'resumen'     => 'Plato emblemático del oriente boliviano: arroz con charque (u otras carnes), huevo y plátano.',
                'cuerpo'      => '<p>El <strong>majadito</strong> (o <em>majao</em>) es un salteado de arroz con charque u otras carnes, servido con huevo y plátano. Es uno de los platos más representativos de la cocina cruceña.</p>',
                'portada_url' => 'https://commons.wikimedia.org/wiki/File:Majadito.jpg',
                'estado'      => 'publicado',
            ],

            // Sombrero de Saó
            [
                'categoria'   => 'Artesanías Locales',
                'titulo'      => 'Sombrero de Saó',
                'resumen'     => 'Prenda artesanal hecha con hojas de la palmera saó; símbolo cultural cruceño.',
                'cuerpo'      => '<p>El <strong>sombrero de saó</strong>, tejido con hojas de <em>Trithrinax schizophylla</em>, es emblema del oriente boliviano y símbolo cultural cruceño. Está presente en actos cívicos y fiestas tradicionales.</p>',
                'portada_url' => 'https://commons.wikimedia.org/wiki/File:Sombreo_de_sa%C3%B3.jpg',
                'estado'      => 'publicado',
            ],

            // Fundación / Historia regional (opcional puedes cambiar por “Casa de la Cultura R.O.R.”)
            [
                'categoria'   => 'Historia Regional',
                'titulo'      => 'Historia de Santa Cruz: fundación y traslado',
                'resumen'     => 'La ciudad fue fundada en 1561 por Ñuflo de Chaves y trasladada varias veces hasta su ubicación actual.',
                'cuerpo'      => '<p><strong>Santa Cruz de la Sierra</strong> fue fundada en 1561 por Ñuflo de Chaves. La ciudad experimentó traslados hasta asentarse en su emplazamiento actual, desde donde se consolidó como centro económico y cultural del oriente boliviano.</p>',
                'portada_url' => null, // puedes reemplazar por una imagen histórica con licencia libre si lo deseas
                'estado'      => 'publicado',
            ],

            // Parque Nacional Amboró
            [
                'categoria'   => 'Patrimonio Natural',
                'titulo'      => 'Parque Nacional Amboró',
                'resumen'     => 'Área protegida de altísima biodiversidad en el “codo de los Andes”, en el Dpto. de Santa Cruz.',
                'cuerpo'      => '<p>El <strong>Parque Nacional Amboró</strong> (1984) abarca ~4.425 km² y resguarda una biodiversidad excepcional con más de 900 especies de aves y numerosos mamíferos. Su ubicación en el encuentro de Yungas, Amazonía, Chiquitanía y Chaco explica su gran diversidad.</p>',
                'portada_url' => 'https://commons.wikimedia.org/wiki/File:Ambor%C3%B3,_Helechos_gigantes.JPG',
                'estado'      => 'publicado',
            ],

            // Virgen de Cotoca
            [
                'categoria'   => 'Festividades Religiosas',
                'titulo'      => 'Virgen de Cotoca',
                'resumen'     => 'Peregrinación masiva cada 8 de diciembre al santuario de Cotoca, patrona muy venerada en el oriente.',
                'cuerpo'      => '<p>La <strong>Virgen de Cotoca</strong> convoca una multitudinaria peregrinación cada 8 de diciembre. Su santuario, en el municipio de Cotoca (Santa Cruz), es referencia de la religiosidad popular oriental.</p>',
                'portada_url' => 'https://commons.wikimedia.org/wiki/File:Santuario_de_la_Virgen_de_Cotoca.JPG',
                'estado'      => 'publicado',
            ],
        ];

        foreach ($items as $i) {
            Contenido::create([
                'categoria_id' => $cat($i['categoria']),
                'autor_id'     => $admin->id,
                'titulo'       => $i['titulo'],
                'resumen'      => $i['resumen'],
                'cuerpo'       => $i['cuerpo'],
                'portada_url'  => $i['portada_url'],
                'estado'       => $i['estado'],
            ]);
        }
    }
}

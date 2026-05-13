<?php

namespace Database\Seeders;

use App\Models\Prueba;
use App\Models\User;
use Illuminate\Database\Seeder;

class PruebaSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('roles', fn($q) => $q->where('name', 'admin'))->first();

        if (!$admin) return;

        Prueba::updateOrCreate(
            ['titulo' => 'CRUD de Clientes'],
            [
                'descripcion'      => 'Prueba técnica de fundamentos Laravel: construir un CRUD completo de clientes con validaciones, consultas SQL y reporte de pruebas.',
                'nivel'            => 'pasante',
                'duracion_minutos' => 120,
                'tags'             => ['Laravel 12', 'Tailwind CSS', 'MySQL'],
                'estado'           => 'publicada',
                'creado_por'       => $admin->id,
                'contenido'        => [
                    [
                        'titulo' => '🗄️  Base de Datos',
                        'tipo'   => 'bd',
                        'archivo' => 'clients.sql',
                        'bd'      => 'clients_crud',
                        'tabla'   => 'clients',
                        'advertencia' => 'La BD tiene un error intencional. Debes identificarlo en la sección Pruebas BD.',
                        'columnas' => [
                            ['campo'=>'id',         'tipo'=>'BIGINT',       'restricciones'=>'PK · Auto-increment', 'pk'=>true],
                            ['campo'=>'nombre',      'tipo'=>'VARCHAR(100)', 'restricciones'=>'NOT NULL',            'pk'=>false],
                            ['campo'=>'email',       'tipo'=>'VARCHAR(255)', 'restricciones'=>'NOT NULL · UNIQUE',   'pk'=>false],
                            ['campo'=>'telefono',    'tipo'=>'VARCHAR(20)',  'restricciones'=>'Nullable',            'pk'=>false],
                            ['campo'=>'empresa',     'tipo'=>'VARCHAR(100)', 'restricciones'=>'Nullable',            'pk'=>false],
                            ['campo'=>'estado',      'tipo'=>'BOOLEAN',      'restricciones'=>'NOT NULL · Default: true', 'pk'=>false],
                            ['campo'=>'created_at',  'tipo'=>'TIMESTAMP',    'restricciones'=>'Auto (Laravel)',      'pk'=>false],
                            ['campo'=>'updated_at',  'tipo'=>'TIMESTAMP',    'restricciones'=>'Auto (Laravel)',      'pk'=>false],
                        ],
                        'pasos' => [
                            'Descarga el archivo clients.sql desde la sección ⬇ Recursos',
                            'Importa la BD en phpMyAdmin: base de datos clients_crud',
                            'Crea un proyecto Laravel 12 nuevo',
                            'Configura tu .env con la BD clients_crud',
                            'Instala Tailwind CSS',
                        ],
                    ],
                    [
                        'titulo' => '⚙️  CRUD',
                        'tipo'   => 'crud',
                        'operaciones' => [
                            [
                                'emoji'=>'➕', 'titulo'=>'Crear Cliente', 'color'=>'#4f46e5',
                                'items'=>[
                                    'Vista formulario (create.blade.php)',
                                    'POST /clients → store()',
                                    'Validaciones en servidor',
                                    'Mensaje flash de éxito',
                                    'Redirección al listado',
                                ],
                            ],
                            [
                                'emoji'=>'👁️', 'titulo'=>'Ver / Listar', 'color'=>'#0891b2',
                                'items'=>[
                                    'Tabla con todos los clientes (index.blade.php)',
                                    'Detalle individual (show.blade.php)',
                                    'Mensaje si no hay clientes registrados',
                                ],
                            ],
                            [
                                'emoji'=>'✏️', 'titulo'=>'Editar Cliente', 'color'=>'#d97706',
                                'items'=>[
                                    'Formulario pre-poblado (edit.blade.php)',
                                    'PUT /clients/{id} → update()',
                                    'Email único excepto el propio registro',
                                    'Redirección al listado',
                                ],
                            ],
                            [
                                'emoji'=>'🗑️', 'titulo'=>'Eliminar Cliente', 'color'=>'#dc2626',
                                'items'=>[
                                    'Botón con confirm() JS antes de borrar',
                                    'DELETE /clients/{id} → destroy()',
                                    'Mensaje flash de confirmación',
                                    'Redirección al listado',
                                ],
                            ],
                        ],
                    ],
                    [
                        'titulo' => '🛡️  Validaciones',
                        'tipo'   => 'validaciones',
                        'nota'   => 'Las validaciones deben implementarse tanto en la base de datos (restricciones de columna: NOT NULL, UNIQUE, etc.) como en el controlador de Laravel (validate() o Form Request). No se acepta solo validación frontend.',
                        'campos' => [
                            ['campo'=>'nombre',   'requerido'=>true,  'reglas'=>['required','string','max:100'],        'nota'=>'Obligatorio · máx 100 caracteres'],
                            ['campo'=>'email',    'requerido'=>true,  'reglas'=>['required','email','unique'],          'nota'=>'Obligatorio · formato válido · único en BD. En edición: único excepto el cliente actual.'],
                            ['campo'=>'telefono', 'requerido'=>false, 'reglas'=>['nullable','string'],                  'nota'=>'No es requerido'],
                            ['campo'=>'empresa',  'requerido'=>false, 'reglas'=>['nullable','string'],                  'nota'=>'No es requerido'],
                            ['campo'=>'estado',   'requerido'=>true,  'reglas'=>['required','boolean'],                 'nota'=>'Solo valores: 1 (activo) o 0 (inactivo)'],
                        ],
                    ],
                    [
                        'titulo' => '🧪  Pruebas BD',
                        'tipo'   => 'pruebas_bd',
                        'intro'  => 'Ejecuta cada consulta en phpMyAdmin y escribe los resultados obtenidos.',
                        'advertencia' => 'Identifica el error intencional de la BD importada y descríbelo en la consulta 1.',
                        'consultas' => [
                            ['id'=>1, 'titulo'=>'Identificar el error intencional',          'pregunta'=>'Examina la BD importada. ¿Qué error intencional tiene? Descríbelo con detalle.',                                                     'sql'=>"-- Examina la estructura y los datos de la tabla\nDESCRIBE clients;\nSELECT * FROM clients LIMIT 5;"],
                            ['id'=>2, 'titulo'=>'CRUD completo con clientes reales',         'pregunta'=>'Crea a Juan Pérez (juan@example.com, +591 1234 5678, Tech Solutions, Activo), vélo en el listado, edita un dato y elimina un segundo cliente de prueba.', 'sql'=>''],
                            ['id'=>3, 'titulo'=>'Contar clientes activos e inactivos',      'pregunta'=>'¿Cuántos clientes activos hay? ¿Cuántos inactivos? Escribe los números.',                                                              'sql'=>"SELECT COUNT(*) FROM clients WHERE estado = 1;\nSELECT COUNT(*) FROM clients WHERE estado = 0;"],
                            ['id'=>4, 'titulo'=>'Buscar emails duplicados',                  'pregunta'=>'¿Hay emails duplicados en la BD? ¿Qué devuelve la consulta?',                                                                         'sql'=>"SELECT email, COUNT(*) as total\nFROM clients\nGROUP BY email\nHAVING COUNT(*) > 1;"],
                            ['id'=>5, 'titulo'=>'Tipo de dato del campo estado',             'pregunta'=>'¿Qué tipo de dato tiene el campo `estado`? ¿Coincide con lo que esperabas en la migración?',                                         'sql'=>'DESCRIBE clients;'],
                            ['id'=>6, 'titulo'=>'Clientes ordenados por nombre',             'pregunta'=>'Lista todos los clientes ordenados por nombre. ¿En qué orden aparecen?',                                                              'sql'=>'SELECT nombre, email, estado FROM clients ORDER BY nombre ASC;'],
                        ],
                    ],
                    [
                        'titulo' => '✅  Entrega',
                        'tipo'   => 'entrega',
                        'archivos' => [
                            ['n'=>'1', 'titulo'=>'Código fuente',   'desc'=>'Proyecto Laravel completo sin la carpeta vendor/.',  'color'=>'#4f46e5', 'formato'=>'ZIP o RAR'],
                            ['n'=>'2', 'titulo'=>'Documentación',   'desc'=>'Reporte con los resultados de las 6 consultas BD. Puede ser un PDF adjunto o un enlace a Google Docs.', 'color'=>'#059669', 'formato'=>'PDF · Google Docs'],
                        ],
                        'fases' => [
                            ['tarea'=>'Preparación (importar BD, crear proyecto, .env, Tailwind)', 'tiempo'=>'15 min', 'color'=>'#4f46e5'],
                            ['tarea'=>'Desarrollo CRUD (controlador, modelo, vistas, validaciones)', 'tiempo'=>'90 min', 'color'=>'#059669'],
                            ['tarea'=>'Pruebas BD (6 consultas + reporte)',                          'tiempo'=>'15 min', 'color'=>'#d97706'],
                        ],
                        'total' => '2 horas',
                    ],
                ],
            ]
        );
    }
}

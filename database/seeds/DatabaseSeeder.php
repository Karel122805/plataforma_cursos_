<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Storage::deleteDirectory('courses');
        Storage::deleteDirectory('users');

        Storage::makeDirectory('courses');
        Storage::makeDirectory('users');

        factory(\App\Role::class, 1)->create(['nombre' => 'admin']);
        factory(\App\Role::class, 1)->create(['nombre' => 'teacher']);
        factory(\App\Role::class, 1)->create(['nombre' => 'student']);

        \DB::table('users')->insert([
            0 => [
                'id'                => 1,
                'role_id'           => \App\Role::ADMINISTRADOR,
                'name'              => 'Alicia',
                'lastName'          => 'Ortiz Montes',
                'email'             => 'alicia@gmail.com',
                'clave'             => 'ADM01',
                'password'          => bcrypt('12345678'),
                'view_password'     => '12345678',
                'slug'              => 'alicia-ortiz-montes',
                'created_at'        => '2018-11-26 13:00:00',
                'updated_at'        => '2018-11-26 13:00:00',
                'remember_token'    => str_random(10),
            ],
            1 => [
                'id'                => 2,
                'role_id'           => \App\Role::ADMINISTRADOR,
                'name'              => 'Karel',
                'lastName'          => 'Vargas Pelcastre',
                'email'             => 'vargaskarel28@gmail.com',
                'clave'             => 'ADM02',
                'password'          => bcrypt('12345678'),
                'view_password'     => '12345678',
                'slug'              => 'karel-vargas-pelcastre',
                'created_at'        => '2018-11-26 13:00:00',
                'updated_at'        => '2018-11-26 13:00:00',
                'remember_token'    => str_random(10),
            ],
            2 => [
                'id'                => 3,
                'role_id'           => \App\Role::PROFESOR,
                'name'              => 'Silvia',
                'lastName'          => 'Martinez',
                'email'             => 'silvia@gmail.com',
                'clave'             => '18320001',
                'password'          => bcrypt('12345678'),
                'view_password'     => '12345678',
                'slug'              => 'silvia-martinez',
                'created_at'        => '2018-08-10 14:27:56',
                'updated_at'        => '2018-08-10 14:27:56',
                'remember_token'    => str_random(10),
            ],
            3 => [
                'id'                => 4,
                'role_id'           => \App\Role::PROFESOR,
                'name'              => 'Javier',
                'lastName'          => 'Ortega',
                'email'             => 'javiortega@gmail.com',
                'clave'             => '18320002',
                'password'          => bcrypt('12345678'),
                'view_password'     => '12345678',
                'slug'              => 'javier-ortega',
                'created_at'        => '2018-08-10 14:27:56',
                'updated_at'        => '2018-08-10 14:27:56',
                'remember_token'    => str_random(10),
            ],
            4 => [
                'id'                => 5,
                'role_id'           => \App\Role::PROFESOR,
                'name'              => 'Alejandra',
                'lastName'          => 'Montes',
                'email'             => 'alejandra@gmail.com',
                'clave'             => '18320003',
                'password'          => bcrypt('12345678'),
                'view_password'     => '12345678',
                'slug'              => 'alejandra-montes',
                'created_at'        => '2018-08-10 14:27:56',
                'updated_at'        => '2018-08-10 14:27:56',
                'remember_token'    => str_random(10),
            ],
            5 => [
                'id'                => 6,
                'role_id'           => \App\Role::PROFESOR,
                'name'              => 'Jaime',
                'lastName'          => 'Gomez',
                'email'             => 'jaimegomez@gmail.com',
                'clave'             => '18320004',
                'password'          => bcrypt('12345678'),
                'view_password'     => '12345678',
                'slug'              => 'jaime-gomez',
                'created_at'        => '2018-08-10 14:27:56',
                'updated_at'        => '2018-08-10 14:27:56',
                'remember_token'    => str_random(10),
            ],
            6 => [
                'id'                => 7,
                'role_id'           => \App\Role::ESTUDIANTE,
                'name'              => 'Camila',
                'lastName'          => 'Mondragon',
                'email'             => 'camila@gmail.com',
                'clave'             => '1830001',
                'password'          => bcrypt('12345678'),
                'view_password'     => '12345678',
                'slug'              => 'camila-mondragon',
                'created_at'        => '2018-08-10 14:27:56',
                'updated_at'        => '2018-08-10 14:27:56',
                'remember_token'    => str_random(10),
            ],
            7 => [
                'id'                => 8,
                'role_id'           => \App\Role::ESTUDIANTE,
                'name'              => 'Mario',
                'lastName'          => 'Santillan',
                'email'             => 'mario@gmail.com',
                'clave'             => '1830002',
                'password'          => bcrypt('12345678'),
                'view_password'     => '12345678',
                'slug'              => 'mario-santillan',
                'created_at'        => '2018-08-10 14:27:56',
                'updated_at'        => '2018-08-10 14:27:56',
                'remember_token'    => str_random(10),
            ],
        ]);

        \DB::table('administrators')->insert([
            0 => [
                'id'        => 1,
                'user_id'   => 1,
                'created_at'=> now(),
                'updated_at'=> now(),
            ],
            1 => [
                'id'        => 2,
                'user_id'   => 2,
                'created_at'=> now(),
                'updated_at'=> now(),
            ],
        ]);

        \DB::table('teachers')->insert([
            0 => [
                'id'         => 1,
                'user_id'    => 3,
                'profesion'  => 'Ingeniero en software',
                'biografia'  => 'Profesor con experiencia en desarrollo de software.',
                'curriculum' => null,
                'public_url' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            1 => [
                'id'         => 2,
                'user_id'    => 4,
                'profesion'  => 'Licenciado',
                'biografia'  => 'Profesor con experiencia docente.',
                'curriculum' => null,
                'public_url' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            2 => [
                'id'         => 3,
                'user_id'    => 5,
                'profesion'  => 'Licenciado',
                'biografia'  => 'Profesor especialista en contenidos teóricos.',
                'curriculum' => null,
                'public_url' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            3 => [
                'id'         => 4,
                'user_id'    => 6,
                'profesion'  => 'Ingeniero en Telematica',
                'biografia'  => 'Profesor con experiencia en redes y telemática.',
                'curriculum' => null,
                'public_url' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        \DB::table('students')->insert([
            0 => [
                'id'         => 1,
                'user_id'    => 7,
                'carrera'    => 'Ingeniería en software',
                'domicilio'  => 'Justo Sierra Av. Emiliano',
                'telefono'   => '7712288276',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            1 => [
                'id'         => 2,
                'user_id'    => 8,
                'carrera'    => 'Ingeniería en biomédica',
                'domicilio'  => 'Miguel Hidalgo Av. Francisco Villa',
                'telefono'   => '5546781233',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        factory(\App\Goal::class, 3)->create(['student_id' => 1]);
        factory(\App\Goal::class, 3)->create(['student_id' => 2]);

        \DB::table('courses')->insert([
            0 => [
                'id'               => 1,
                'administrator_id' => 1,
                'teacher_id'       => 1,
                'nombre'           => 'Introducción al Desarrollo Web',
                'descripcion'      => 'Curso básico sobre fundamentos de desarrollo web, estructura de sitios y tecnologías esenciales.',
                'objetivo'         => 'Comprender los conceptos básicos del desarrollo web y crear una primera estructura funcional.',
                'slug'             => 'introduccion-al-desarrollo-web',
                'imagen'           => null,
                'prioridad'        => 1,
                'estado'           => \App\Course::PUBLICADO,
                'tiempo'           => 20,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            1 => [
                'id'               => 2,
                'administrator_id' => 2,
                'teacher_id'       => 2,
                'nombre'           => 'Bases de Datos Relacionales',
                'descripcion'      => 'Curso introductorio al diseño de bases de datos, tablas, relaciones y consultas SQL.',
                'objetivo'         => 'Diseñar y consultar bases de datos relacionales aplicando buenas prácticas.',
                'slug'             => 'bases-de-datos-relacionales',
                'imagen'           => null,
                'prioridad'        => 2,
                'estado'           => \App\Course::PUBLICADO,
                'tiempo'           => 18,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            2 => [
                'id'               => 3,
                'administrator_id' => 1,
                'teacher_id'       => 3,
                'nombre'           => 'Programación Orientada a Objetos',
                'descripcion'      => 'Curso enfocado en clases, objetos, herencia, encapsulamiento y polimorfismo.',
                'objetivo'         => 'Aplicar principios de programación orientada a objetos en el desarrollo de soluciones.',
                'slug'             => 'programacion-orientada-a-objetos',
                'imagen'           => null,
                'prioridad'        => 3,
                'estado'           => \App\Course::PUBLICADO,
                'tiempo'           => 24,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            3 => [
                'id'               => 4,
                'administrator_id' => 2,
                'teacher_id'       => 4,
                'nombre'           => 'Redes y Telecomunicaciones',
                'descripcion'      => 'Curso de fundamentos de redes, protocolos, topologías y comunicación de datos.',
                'objetivo'         => 'Identificar componentes, funcionamiento y conceptos esenciales de redes y telecomunicaciones.',
                'slug'             => 'redes-y-telecomunicaciones',
                'imagen'           => null,
                'prioridad'        => 4,
                'estado'           => \App\Course::PUBLICADO,
                'tiempo'           => 22,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
        ]);

        $this->call(ChatterTableSeeder::class);
    }
}
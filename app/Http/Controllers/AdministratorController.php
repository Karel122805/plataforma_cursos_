<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\PreRegister;
use App\User;
use App\Role;
use App\Student;
use App\Conversation;
use App\Teacher;
use App\Course;
use App\Lesson;
use App\Advance;
use App\Result;
use Carbon\Carbon;
use App\Mail\SendToNewUser;
use App\Mail\CoursePublished;
use App\Mail\CoursesFinished;
use Illuminate\Support\Facades\Hash;
use App\Mail\AccessToCourse;
use App\VueTables\EloquentVueTables;

class AdministratorController extends Controller
{
    // Función para obtener los alumnos pre-registrados
    public function pre_register()
    {
        $registers = PreRegister::orderBy('id', 'DESC')->paginate(10);

        foreach (auth()->user()->unreadNotifications->where('type', 'App\Notifications\NewPreRegister') as $notification) {
            $notification->markAsRead();
            $notification->delete();
        }

        return view('admin.pre_register', compact('registers'));
    }

    // Función para aprobar a un pre-registro
    public function approve_student()
    {
        try {
            \DB::beginTransaction();

            $anio = substr(Carbon::now()->format('Y'), 2, 2);
            $mes = Carbon::now()->format('m');

            if (in_array($mes, ['01', '02', '03', '04'])) {
                $periodo = 1;
            } elseif (in_array($mes, ['05', '06', '07', '08'])) {
                $periodo = 2;
            } else {
                $periodo = 3;
            }

            $u = Student::count() + 1;

            if ($u < 10) {
                $num = '000' . $u;
            } elseif ($u < 100) {
                $num = '00' . $u;
            } elseif ($u < 1000) {
                $num = '0' . $u;
            } else {
                $num = (string) $u;
            }

            $clave = $anio . $periodo . $num;

            $info = request('info');
            $data = [];
            parse_str($info, $data);

            $contrasena = str_random(8);

            $user = new User();
            $user->role_id = Role::ESTUDIANTE;
            $user->name = $data['nameu'];
            $user->lastName = $data['lastName'];
            $user->email = $data['email'];
            $user->clave = $clave;
            $user->password = Hash::make($contrasena);
            $user->view_password = $contrasena;
            $user->confirmed = 1;
            $user->save();

            $student = new Student();
            $student->user_id = $user->id;
            $student->carrera = $data['carrera'];
            $student->domicilio = $data['domicilio'];
            $student->telefono = $data['telefono'];
            $student->save();

            $pre_register = PreRegister::where('email', $user->email)->first();
            if ($pre_register) {
                $pre_register->delete();
            }

            $course = Course::where([
                ['prioridad', 1],
                ['estado', Course::PUBLICADO],
            ])->first();

            if ($course) {
                $course->students()->attach($student->id, [
                    'fecha_inscripcion' => Carbon::now(),
                ]);

                if ($course->teacher) {
                    Conversation::create([
                        'teacher_id' => $course->teacher->id,
                        'user_id' => $user->id,
                    ]);
                }
            }

            \DB::commit();

            try {
                \Mail::to($user->email)->send(
                    new SendToNewUser($user->name, $user->lastName, $user->clave, $user->view_password)
                );

                if ($course && $course->teacher) {
                    \Mail::to($user->email)->send(
                        new AccessToCourse(
                            $user->name,
                            $user->lastName,
                            $course->teacher->user->name,
                            $course->teacher->user->lastName,
                            $course->nombre,
                            $course->slug
                        )
                    );
                }
            } catch (\Exception $mailException) {
            }

            return response()->json(['res' => true]);
        } catch (\Exception $exception) {
            \DB::rollBack();

            return response()->json([
                'res' => false,
                'error' => $exception->getMessage(),
            ]);
        }
    }

    // Función para mostrar los cursos
    public function inicio()
    {
        $courses = Course::get();
        $publicados = Course::where('estado', Course::PUBLICADO)->get();
        $resultado1 = false;
        $resultado2 = false;
        $curso = Course::where('prioridad', 1)->first();

        if ($publicados->count() > 0) {
            $tiempo = 0;
            $prioridades = [];

            foreach ($publicados as $publicado) {
                $tiempo += $publicado->tiempo;
                $prioridades[] = $publicado->prioridad;
            }

            $ultimo_curso = Course::where('prioridad', max($prioridades))->first();
            $dias = $ultimo_curso->updated_at->diff(Carbon::now());
            $semanas = (int) $dias->format('%h') / 1;
            $resultado1 = $semanas >= $tiempo;
        } else {
            if ($courses->count() > 0) {
                $uno = Course::where('prioridad', 1)->first();
                if ($uno != null && $uno->students_count > 0) {
                    $resultado2 = true;
                }
            }
        }

        return view('admin.inicio', compact('courses', 'resultado1', 'resultado2', 'curso'));
    }

    // Función para iniciar o concluir el mantenimiento
    public function mantenimiento()
    {
        Course::where('estado', Course::PUBLICADO)->update(['estado' => Course::PENDIENTE]);
        return back()->with('message', ['success', __("Listo, los cursos ya pueden ser editados")]);
    }

    // Función para mostrar los cursos con vuetables
    public function coursesJson()
    {
        if (request()->ajax()) {
            $vueTables = new EloquentVueTables;
            $data = $vueTables->get(new Course, ['id', 'nombre', 'estado', 'teacher_id'], ['teacher']);
            return response()->json($data);
        }

        return abort(401);
    }

    // Función para actualizar el estado del curso
    public function updateCourseEstado($id)
    {
        $courses = Course::get();
        $course = Course::find($id);

        if ($course->estado == Course::PENDIENTE) {
            $prioridades = [];

            foreach ($courses as $coursep) {
                $prioridades[] = $coursep->prioridad;
            }

            if ($course->prioridad == $courses->where('estado', Course::PUBLICADO)->count() + 1) {
                $count_answers = 0;
                $total = ($course->lessons_count * 4);

                if ($course->teacher_id != null && $course->imagen != null && $course->lessons_count > 0) {
                    foreach ($course->lessons as $lesson) {
                        foreach ($lesson->questions as $question) {
                            if ($question->answers_count > 0) {
                                ++$count_answers;
                            }
                        }
                    }

                    if ($count_answers != $total) {
                        return back()->with('message', ['warning', __("Faltan respuestas de preguntas por definir")]);
                    } else {
                        $course->estado = Course::PUBLICADO;
                        $course->save();

                        \Mail::to($course->teacher->user->email)->send(
                            new CoursePublished(
                                $course->teacher->user->name,
                                $course->teacher->user->lastName,
                                $course->nombre
                            )
                        );

                        return back()->with('message', ['success', __("Curso dado de alta")]);
                    }
                } else {
                    return back()->with('message', ['warning', __("Faltan datos del curso, favor de revisar")]);
                }
            } else {
                return back()->with('message', ['warning', __("El curso no puede ser publicado, verifique la prioridad")]);
            }
        } else {
            $course->estado = Course::PENDIENTE;
            $course->save();

            return back()->with('message', ['info', __("Curso dado de de baja")]);
        }
    }

    // Función para borrar pre-registro
    public function delete_student($id)
    {
        try {
            \DB::beginTransaction();

            $pre_register = PreRegister::find($id);
            if ($pre_register) {
                $pre_register->delete();
            }

            $success = true;
        } catch (\Exception $exception) {
            \DB::rollBack();
            $success = false;
        }

        if ($success === true) {
            \DB::commit();
            return back()->with('message', ['dark', __("Registro eliminado")]);
        }

        return back()->with('message', ['danger', __("Ocurrió un error, vuelve a intentarlo por favor")]);
    }

    // Función para obtener la vista de usuarios
    public function get_users()
    {
        return view('admin.users');
    }

    // Función para obtener a todos los estudiantes activos
    public function students()
    {
        $students = User::where('role_id', Role::ESTUDIANTE)->with('student')->get();
        $information = 'partials.students.btn-information';

        return \DataTables::of($students)
            ->addColumn('information', $information)
            ->rawColumns(['information'])
            ->make(true);
    }

    // Función para obtener a todos los estudiantes inactivos
    public function students_inactive()
    {
        $students_inactive = User::where('role_id', Role::ESTUDIANTE)->with('student')->onlyTrashed()->get();
        $information = 'partials.students.btn-information_inactive';

        return \DataTables::of($students_inactive)
            ->addColumn('information', $information)
            ->rawColumns(['information'])
            ->make(true);
    }

    // Función para obtener a todos los profesores
    public function teachers()
    {
        $teachers = User::where('role_id', Role::PROFESOR)->with('teacher')->withTrashed()->get();
        $information = 'partials.teachers.btn-information';

        return \DataTables::of($teachers)
            ->addColumn('information', $information)
            ->rawColumns(['information'])
            ->make(true);
    }

    // Función para obtener todos los cursos creados
    public function courses()
    {
        $courses = Course::get();
        $information = 'partials.courses.btn-information';

        return \DataTables::of($courses)
            ->addColumn('information', $information)
            ->rawColumns(['information'])
            ->make(true);
    }

    // Función para cambiar estado del curso al estudiante
    public function change_status($course_id, $student_id)
    {
        $course = Course::find($course_id);
        $student = Student::find($student_id);

        try {
            \DB::beginTransaction();

            $course->students()
                ->where([
                    ['course_id', $course->id],
                    ['student_id', $student->id],
                ])->update(['situacion' => Course::CURSADA]);

            $next = $course->prioridad + 1;

            if ($next <= Course::where('estado', 1)->count()) {
                $coursen = Course::where('prioridad', $next)->first();

                $coursen->students()->attach($student->id, [
                    'fecha_inscripcion' => Carbon::now(),
                ]);

                if ($coursen->teacher) {
                    Conversation::create([
                        'teacher_id' => $coursen->teacher->id,
                        'user_id' => $student->user->id,
                    ]);

                    \Mail::to($student->user->email)->send(
                        new AccessToCourse(
                            $student->user->name,
                            $student->user->lastName,
                            $coursen->teacher->user->name,
                            $coursen->teacher->user->lastName,
                            $coursen->nombre,
                            $coursen->slug
                        )
                    );
                }

                \DB::commit();
                return back()->with('message', ['success', __("Inscrito correctamente")]);
            }

            \Mail::to($student->user->email)->send(
                new CoursesFinished($student->user->name, $student->user->lastName)
            );

            \DB::commit();
            return back()->with('message', ['success', __("Correcto")]);
        } catch (\Exception $exception) {
            \DB::rollBack();
            return back()->with('message', ['danger', __("Ocurrió un error, vuelve a intentarlo por favor")]);
        }
    }

    // Función para reiniciar avance del alumno
    public function restart_progress($course_id, $student_id)
    {
        $advances = Advance::where([
            ['course_id', $course_id],
            ['student_id', $student_id],
        ])->get();

        $results = Result::where([
            ['course_id', $course_id],
            ['student_id', $student_id],
        ])->get();

        try {
            \DB::beginTransaction();

            $advance_id = [];
            $result_id = [];

            foreach ($advances as $advance) {
                $advance_id[] = $advance->id;
            }

            foreach ($results as $result) {
                $result_id[] = $result->id;
            }

            if (!empty($advance_id)) {
                Advance::destroy($advance_id);
            }

            if (!empty($result_id)) {
                Result::destroy($result_id);
            }

            \DB::table('course_student')
                ->where([
                    ['course_id', $course_id],
                    ['student_id', $student_id],
                ])->update(['avance' => 0]);

            $success = true;
        } catch (\Exception $exception) {
            \DB::rollBack();
            $success = false;
        }

        if ($success === true) {
            \DB::commit();
            return back()->with('message', ['info', __("Datos del curso reiniciados")]);
        }

        return back()->with('message', ['danger', __("Ocurrió un error, vuelve a intentarlo por favor")]);
    }

    public function remove_status($id)
    {
        try {
            \DB::beginTransaction();

            \DB::table('course_student')->where([
                ['student_id', $id],
                ['situacion', Course::CURSANDO],
            ])->delete();

            $success = true;
        } catch (\Exception $exception) {
            \DB::rollBack();
            $success = false;
        }

        if ($success === true) {
            \DB::commit();
            return back()->with('message', ['info', __("Acción realizada correctamente")]);
        }

        return back()->with('message', ['danger', __("Ocurrió un error, vuelve a intentarlo por favor")]);
    }
}
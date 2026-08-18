<?php

use App\Controllers\AuthController;
use App\Controllers\AppointmentController;
use App\Controllers\DashboardController;
use App\Controllers\DoctorController;
use App\Controllers\HomeController;
use App\Controllers\PatientController;
use App\Controllers\PublicScheduleController;
use App\Controllers\PublicWaitlistController;
use App\Controllers\ReportController;
use App\Controllers\ScheduleController;
use App\Controllers\SpecialtyController;
use App\Controllers\UnitController;
use App\Controllers\UserController;
use App\Controllers\WaitlistController;
use App\Core\Router;

$router = new Router();

$router->get('/', [HomeController::class, 'index']);
$router->get('/horarios', [PublicScheduleController::class, 'index']);
$router->get('/agendar', [PublicScheduleController::class, 'create']);
$router->post('/agendar', [PublicScheduleController::class, 'store']);
$router->get('/minhas-consultas', [PublicScheduleController::class, 'myAppointments']);
$router->post('/minhas-consultas/cancelar', [PublicScheduleController::class, 'cancelMyAppointment']);
$router->post('/minhas-consultas/fila/cancelar', [PublicScheduleController::class, 'cancelMyWaitlistEntry']);
$router->get('/minha-consulta', [PublicScheduleController::class, 'appointment']);
$router->post('/minha-consulta/cancelar', [PublicScheduleController::class, 'cancelAppointment']);
$router->get('/entrar-fila', [PublicWaitlistController::class, 'create']);
$router->post('/entrar-fila', [PublicWaitlistController::class, 'store']);
$router->get('/oferta', [PublicWaitlistController::class, 'offer']);
$router->post('/oferta/aceitar', [PublicWaitlistController::class, 'acceptOffer']);
$router->post('/oferta/recusar', [PublicWaitlistController::class, 'refuseOffer']);

$router->get('/login', [AuthController::class, 'showLogin'], ['guest']);
$router->post('/login', [AuthController::class, 'login'], ['guest']);
$router->post('/logout', [AuthController::class, 'logout'], ['auth']);

$router->get('/painel', [DashboardController::class, 'index'], ['auth']);

$router->get('/pacientes', [PatientController::class, 'index'], ['auth']);
$router->get('/pacientes/novo', [PatientController::class, 'create'], ['auth']);
$router->post('/pacientes/salvar', [PatientController::class, 'store'], ['auth']);
$router->get('/pacientes/editar', [PatientController::class, 'edit'], ['auth']);
$router->post('/pacientes/atualizar', [PatientController::class, 'update'], ['auth']);
$router->post('/pacientes/excluir', [PatientController::class, 'destroy'], ['auth']);

$router->get('/medicos', [DoctorController::class, 'index'], ['auth', 'role:administrador']);
$router->get('/medicos/novo', [DoctorController::class, 'create'], ['auth', 'role:administrador']);
$router->post('/medicos/salvar', [DoctorController::class, 'store'], ['auth', 'role:administrador']);
$router->get('/medicos/editar', [DoctorController::class, 'edit'], ['auth', 'role:administrador']);
$router->post('/medicos/atualizar', [DoctorController::class, 'update'], ['auth', 'role:administrador']);
$router->post('/medicos/excluir', [DoctorController::class, 'destroy'], ['auth', 'role:administrador']);

$router->get('/especialidades', [SpecialtyController::class, 'index'], ['auth', 'role:administrador']);
$router->get('/especialidades/novo', [SpecialtyController::class, 'create'], ['auth', 'role:administrador']);
$router->post('/especialidades/salvar', [SpecialtyController::class, 'store'], ['auth', 'role:administrador']);
$router->get('/especialidades/editar', [SpecialtyController::class, 'edit'], ['auth', 'role:administrador']);
$router->post('/especialidades/atualizar', [SpecialtyController::class, 'update'], ['auth', 'role:administrador']);
$router->post('/especialidades/excluir', [SpecialtyController::class, 'destroy'], ['auth', 'role:administrador']);

$router->get('/unidades', [UnitController::class, 'index'], ['auth', 'role:administrador']);
$router->get('/unidades/novo', [UnitController::class, 'create'], ['auth', 'role:administrador']);
$router->post('/unidades/salvar', [UnitController::class, 'store'], ['auth', 'role:administrador']);
$router->get('/unidades/editar', [UnitController::class, 'edit'], ['auth', 'role:administrador']);
$router->post('/unidades/atualizar', [UnitController::class, 'update'], ['auth', 'role:administrador']);
$router->post('/unidades/excluir', [UnitController::class, 'destroy'], ['auth', 'role:administrador']);

$router->get('/agenda', [ScheduleController::class, 'index'], ['auth']);
$router->get('/agenda/novo', [ScheduleController::class, 'create'], ['auth']);
$router->post('/agenda/salvar', [ScheduleController::class, 'store'], ['auth']);
$router->get('/agenda/gerar', [ScheduleController::class, 'bulkCreate'], ['auth']);
$router->post('/agenda/gerar', [ScheduleController::class, 'bulkStore'], ['auth']);
$router->get('/agenda/editar', [ScheduleController::class, 'edit'], ['auth']);
$router->post('/agenda/atualizar', [ScheduleController::class, 'update'], ['auth']);
$router->post('/agenda/excluir', [ScheduleController::class, 'destroy'], ['auth']);

$router->get('/agendamentos/novo', [AppointmentController::class, 'create'], ['auth']);
$router->post('/agendamentos/salvar', [AppointmentController::class, 'store'], ['auth']);
$router->post('/agendamentos/cancelar', [AppointmentController::class, 'cancel'], ['auth']);
$router->post('/agendamentos/concluir', [AppointmentController::class, 'complete'], ['auth']);
$router->post('/agendamentos/faltou', [AppointmentController::class, 'noShow'], ['auth']);

$router->get('/fila-espera', [WaitlistController::class, 'index'], ['auth']);
$router->get('/fila-espera/novo', [WaitlistController::class, 'create'], ['auth']);
$router->post('/fila-espera/salvar', [WaitlistController::class, 'store'], ['auth']);
$router->post('/fila-espera/processar', [WaitlistController::class, 'process'], ['auth']);
$router->post('/fila-espera/cancelar', [WaitlistController::class, 'cancel'], ['auth']);

$router->get('/relatorios/consultas', [ReportController::class, 'appointments'], ['auth', 'role:administrador']);
$router->get('/relatorios/fila-espera', [ReportController::class, 'waitlist'], ['auth', 'role:administrador']);
$router->get('/relatorios/logs', [ReportController::class, 'logs'], ['auth', 'role:administrador']);

$router->get('/usuarios', [UserController::class, 'index'], ['auth', 'role:administrador']);
$router->get('/usuarios/novo', [UserController::class, 'create'], ['auth', 'role:administrador']);
$router->post('/usuarios/salvar', [UserController::class, 'store'], ['auth', 'role:administrador']);
$router->get('/usuarios/editar', [UserController::class, 'edit'], ['auth', 'role:administrador']);
$router->post('/usuarios/atualizar', [UserController::class, 'update'], ['auth', 'role:administrador']);
$router->post('/usuarios/excluir', [UserController::class, 'destroy'], ['auth', 'role:administrador']);

return $router;

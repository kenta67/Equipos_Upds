<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Models\Incident;
use App\Models\Status;
use App\Models\User;

final class IncidentController
{
    public function index(): void
    {
        view('incidents/index', [
            'title' => 'Incidentes',
            'incidents' => Incident::all(['estado_id' => $_GET['estado_id'] ?? null]),
            'statuses' => Status::all(),
            'assignableUsers' => Auth::hasRole('Coordinador') ? User::assignableUsers('Docente') : [],
            'selectedStatus' => $_GET['estado_id'] ?? '',
        ]);
    }

    public function create(): void
    {
        if (!Auth::hasRole('Operador')) {
            flash('error', 'Solo el operador puede registrar incidentes.');
            redirect('incidentes');
        }

        view('incidents/create', ['title' => 'Registrar incidente']);
    }

    public function store(): void
    {
        verify_csrf();

        if (!Auth::hasRole('Operador')) {
            flash('error', 'No tienes permiso para registrar incidentes.');
            redirect('incidentes');
        }

        $data = [
            'titulo' => trim((string) ($_POST['titulo'] ?? '')),
            'descripcion' => trim((string) ($_POST['descripcion'] ?? '')),
            'tipo_incidente' => trim((string) ($_POST['tipo_incidente'] ?? 'General')),
            'fecha_hora' => trim((string) ($_POST['fecha_hora'] ?? date('Y-m-d H:i:s'))),
        ];

        if ($data['titulo'] === '' || $data['descripcion'] === '') {
            flash('error', 'Completa el titulo y la descripcion.');
            redirect('incidentes/crear');
        }

        Incident::create($data);
        flash('success', 'Incidente registrado correctamente.');
        redirect('incidentes');
    }

    public function update(): void
    {
        verify_csrf();

        if (!Auth::hasRole('Coordinador')) {
            flash('error', 'Solo el coordinador puede cambiar estados y asignar responsables.');
            redirect('incidentes');
        }

        $incidentId = (int) ($_POST['id'] ?? 0);
        $statusId = (int) ($_POST['estado_id'] ?? 0);
        $assignedUserId = $_POST['usuario_asignado_id'] !== '' ? (int) $_POST['usuario_asignado_id'] : null;

        if ($incidentId <= 0 || $statusId <= 0) {
            flash('error', 'Datos invalidos para actualizar el incidente.');
            redirect('incidentes');
        }

        Incident::updateManagement($incidentId, $statusId, $assignedUserId);
        flash('success', 'Incidente actualizado.');
        redirect('incidentes');
    }
}

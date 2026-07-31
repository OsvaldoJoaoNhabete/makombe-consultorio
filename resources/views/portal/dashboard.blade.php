@extends('layouts.portal')

@section('title', 'Dashboard do Paciente')

@section('content')
<div class="container-fluid py-4">
    
    {{-- CABEÇALHO DE BOAS-VINDAS --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-1">
                                Bem-vindo(a), 
                                {{-- ✅ CORREÇÃO: Usa a variável $patient que vem do controller, com proteção --}}
                                {{ $patient->full_name ?? Auth::user()->name ?? 'Paciente' }}
                            </h3>
                            <p class="mb-0 opacity-75">
                                Aqui está um resumo da sua atividade médica.
                            </p>
                        </div>
                        <div>
                            <i class="fas fa-user-md fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- CARDS DE ESTATÍSTICAS --}}
    <div class="row mb-4">
        @if(isset($stats))
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Consultas Marcadas</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_appointments'] ?? 0 }}</div>
                            </div>
                            <div class="col-auto"><i class="fas fa-calendar fa-2x text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Consultas Realizadas</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['completed_appointments'] ?? 0 }}</div>
                            </div>
                            <div class="col-auto"><i class="fas fa-check-circle fa-2x text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Receitas Médicas</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_prescriptions'] ?? 0 }}</div>
                            </div>
                            <div class="col-auto"><i class="fas fa-pills fa-2x text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Registos Médicos</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_medical_records'] ?? 0 }}</div>
                            </div>
                            <div class="col-auto"><i class="fas fa-folder-open fa-2x text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="col-12">
                <div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> As estatísticas não estão disponíveis.</div>
            </div>
        @endif
    </div>

    {{-- PRÓXIMA CONSULTA --}}
    @if(isset($stats['next_appointment']) && $stats['next_appointment'])
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-light">
                        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-bell"></i> Próxima Consulta</h6>
                    </div>
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <p class="mb-1"><strong>Data:</strong> {{ \Carbon\Carbon::parse($stats['next_appointment']->scheduled_at)->format('d/m/Y \à\s H:i') }}</p>
                                <p class="mb-1"><strong>Médico:</strong> {{ $stats['next_appointment']->doctor->name ?? 'A definir' }}</p>
                                <p class="mb-0"><strong>Especialidade:</strong> {{ $stats['next_appointment']->specialty ?? 'Clínica Geral' }}</p>
                            </div>
                            <div class="col-md-4 text-right">
                                <a href="{{ route('patient.consultations') }}" class="btn btn-primary"><i class="fas fa-eye"></i> Ver Detalhes</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- PRÓXIMAS CONSULTAS AGENDADAS --}}
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-calendar-alt"></i> Próximas Consultas</h6>
                    <a href="{{ route('patient.consultations') }}" class="btn btn-sm btn-primary">Ver Todas</a>
                </div>
                <div class="card-body">
                    @if(isset($upcomingAppointments) && $upcomingAppointments->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Data</th>
                                        <th>Hora</th>
                                        <th>Médico</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($upcomingAppointments as $appointment)
                                        <tr>
                                            {{-- ✅ CORREÇÃO: Usar scheduled_at em vez de appointment_date --}}
                                            <td>{{ \Carbon\Carbon::parse($appointment->scheduled_at)->format('d/m/Y') }}</td>
                                            <td>{{ \Carbon\Carbon::parse($appointment->scheduled_at)->format('H:i') }}</td>
                                            <td>{{ $appointment->doctor->name ?? 'A definir' }}</td>
                                            <td><span class="badge badge-primary">{{ ucfirst($appointment->status) }}</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-times fa-3x text-gray-300 mb-3"></i>
                            <p class="text-muted">Não tem consultas agendadas.<br>
                                <a href="{{ route('patient.schedule') }}">Marcar uma nova consulta</a>
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
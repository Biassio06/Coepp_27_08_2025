<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang='pt-br'>
<head>
    <meta charset='utf-8' />
    <title>Calendário Geral</title>
    <link rel="stylesheet" href="./css/agendamento.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar-scheduler@6.1.14/index.global.min.js'></script>
    <script src='https://cdn.jsdelivr.net/npm/@fullcalendar/core/locales/pt-br.global.js'></script>
    
    <style>
        .container-calendario {
            width: 95%; max-width: 1400px; margin: 20px auto; padding: 20px;
            background-color: #fff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .fc-event {
            cursor: pointer; padding: 3px 5px; overflow: hidden; font-size: 0.9em; border: none !important;
            line-height: 1.4;
        }
        .fc-event-main-frame { flex-direction: column; align-items: flex-start !important; }
        .fc-event-title { font-weight: normal; color: #1e1e1e; }
        .fc-timegrid-slot { height: 2.5em; }
        .fc-timegrid-slot-lane { border-top: 1px solid #dcdcdc !important; }
        .fc-timegrid-col { border-left: 1px solid #dcdcdc; }
        .fc-event-time { font-weight: bold; margin-right: 5px; }


        .fc-col-header-cell-cushion {
            padding: 10px 4px; 
            font-size: 1.1em;
            font-weight: 600;
            color: #333;
        }
        
        /* O cabeçalho de cada aluno (recurso) */
        .fc-resource-cell {
            min-width: 150px; /* Garante que cada coluna tenha uma largura mínima decente */
            white-space: normal !important; /* Permite que nomes longos quebrem a linha */
        }
        
        /* O container principal do calendário */
        .fc .fc-view-harness {
            overflow: auto; /* Adiciona a barra de rolagem horizontal AUTOMATICAMENTE quando necessário */
        }

    </style>
</head>
<body>
    <header class="cabecalho">
        <h1 class="titulo">Calendário Geral</h1>
        <nav>
             <a href="agendamento.php" style="position: absolute; top: 30px; left: 40px; background-color: #a3c9f9; color: #1e1e1e; padding: 10px 16px; border-radius: 8px; font-weight: bold; text-decoration: none; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">Agenda por Aluno</a>
        </nav>
    </header>
    
    <div class="container-calendario">
        <div id='calendar'></div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            schedulerLicenseKey: 'GPL-My-Project-Is-Open-Source',
            initialView: 'resourceTimeGridWeek',
            locale: 'pt-br',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'resourceTimeGridWeek,resourceTimeGridDay,dayGridMonth'
            },
            buttonText: { today: 'Hoje', month: 'Mês', week: 'Semana', day: 'Dia' },
            allDaySlot: false,
            slotMinTime: '09:00:00',
            slotMaxTime: '21:00:00',
            
            displayEventTime: true,
            eventTimeFormat: {
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            },
            
            resources: 'buscar_alunos_recursos.php',
            events: 'buscar_todos_agendamentos.php',
            
            eventContent: function(arg) {
                let tituloDoEvento = '';
                let horaDoEvento = arg.timeText; 
                if (arg.view.type === 'dayGridMonth') {
                    tituloDoEvento = arg.event.extendedProps.aluno;
                    return {
                        html: `<div class="fc-event-main"><span class="fc-event-time">${horaDoEvento}</span><span class="fc-event-title">${tituloDoEvento}</span></div>`
                    };
                } 
                else {
                    tituloDoEvento = arg.event.title;
                    return {
                        html: `<div class="fc-event-main"><div class="fc-event-title">${tituloDoEvento}</div></div>`
                    };
                }
            },
            
            eventDidMount: function(info) {
                info.el.style.backgroundColor = '#a3c9f9';
                info.el.style.color = '#1e1e1e';
            },

            eventClick: function(info) {
                const props = info.event.extendedProps;
                Swal.fire({
                    title: `Paciente: ${info.event.title}`,
                    html: `
                        <b>Aluno:</b> ${props.aluno}<br>
                        <b>Sala:</b> ${props.sala}<br>
                        <b>Status:</b> ${props.status}
                    `,
                    icon: 'info'
                });
            }
        });
        calendar.render();
    });
    </script>
</body>
</html>
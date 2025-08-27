document.addEventListener("DOMContentLoaded", function () {
    // ========== MODAIS (Criação e Estilo) ==========
    const modal = document.createElement("div");
    modal.id = "modal";
    modal.className = "modal";
    modal.style.display = "none";
    modal.innerHTML = `
        <div class="modal-content">
            <h3 id="modal-title">Título</h3>
            <div id="modal-message"></div>
            <div class="modal-input-wrapper">
                <input type="text" id="modal-input" placeholder="Digite aqui..." autocomplete="off" />
            </div>
            <a href="#" id="link-historico" style="display: none; font-size: 12px; margin-top: 5px; text-align: right;">Ver Histórico</a>
            <div class="modal-buttons">
                <button id="modal-confirm">✅ Confirmar</button>
                <button id="modal-cancel">❌ Cancelar</button>
            </div>
        </div>
    `;
    document.body.appendChild(modal);

    const modalEdicao = document.createElement("div");
    modalEdicao.id = "modal-edicao";
    modalEdicao.className = "modal";
    modalEdicao.style.display = "none";
    modalEdicao.innerHTML = `
        <div class="modal-content">
            <h3 id="modal-edicao-title">Editar Agendamento</h3>
            <div id="modal-edicao-message"></div>
            <label>Paciente:</label>
            <div class="modal-input-wrapper">
                <input type="text" id="modal-edicao-paciente-input" autocomplete="off" />
            </div>
            <a href="#" id="link-historico-edicao" style="font-size: 12px; margin-top: 5px; text-align: right;">Ver Histórico</a>
            <label>Sala:</label>
            <select id="modal-edicao-sala-select"></select>
            <div class="modal-buttons">
                <button id="modal-edicao-confirm">✅ Salvar Alterações</button>
                <button id="modal-edicao-cancel">❌ Cancelar</button>
            </div>
        </div>
    `;
    document.body.appendChild(modalEdicao);

    const modalHistorico = document.createElement("div");
    modalHistorico.id = "modal-historico";
    modalHistorico.className = "modal";
    modalHistorico.style.display = "none";
    modalHistorico.innerHTML = `
        <div class="modal-content" style="width: 500px;">
            <h3 id="modal-historico-title">Histórico do Paciente</h3>
            <div id="modal-historico-body" style="max-height: 400px; overflow-y: auto;">Carregando...</div>
            <div class="modal-buttons">
                <button id="modal-historico-fechar">Fechar</button>
            </div>
        </div>
    `;
    document.body.appendChild(modalHistorico);

    const style = document.createElement("style");
    style.innerHTML = `
    .modal { display: none; position: fixed; z-index: 1001; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.4); align-items: center; justify-content: center; }
    .modal-content { background-color: #fff; margin: auto; padding: 20px; border-radius: 12px; width: 320px; box-shadow: 0 4px 12px rgba(0,0,0,0.3); display: flex; flex-direction: column; gap: 10px; font-family: Arial, sans-serif; }
    .modal-content h3 { margin: 0; font-size: 1.2rem; color: #333; }
    .modal-content label { font-size: 14px; color: #555; margin-top: 5px; }
    .modal-content select, .modal input { padding: 8px; border-radius: 6px; border: 1px solid #ccc; font-size: 14px; width: 100%; }
    .modal-input-wrapper { position: relative; width: 100%; }
    .modal-buttons { display: flex; justify-content: flex-end; gap: 10px; margin-top: 10px; }
    .modal-buttons button { padding: 8px 14px; font-size: 14px; border: none; border-radius: 6px; cursor: pointer; transition: background 0.3s; }
    #modal-confirm, #modal-edicao-confirm { background-color: #4CAF50; color: white; }
    #modal-confirm:hover, #modal-edicao-confirm:hover { background-color: #45a049; }
    #modal-cancel, #modal-edicao-cancel, #modal-historico-fechar { background-color: #f44336; color: white; }
    #modal-cancel:hover, #modal-edicao-cancel:hover, #modal-historico-fechar:hover { background-color: #d32f2f; }
    #modal-message, #modal-edicao-message { font-size: 14px; color: #444; }
    #modal-message ul { padding-left: 20px; margin-top: 0; }
    #modal-sugestoes { position: absolute; top: 100%; left: 0; right: 0; z-index: 1002; list-style: none; border: 1px solid #ccc; border-top: none; max-height: 120px; overflow-y: auto; padding: 0; margin-top: 0; background: #fff; box-sizing: border-box; border-radius: 0 0 6px 6px; }
    #modal-sugestoes li { cursor: pointer; padding: 5px 8px; }
    #modal-sugestoes li:hover { background-color: #eee; }
    .swal2-footer button { margin: 0 5px; }
    `;
    document.head.appendChild(style);

    async function abrirModal(titulo, mensagem = "", valorAtual = "", callback, autocompletePacientes = false, carregarSalas = false) {
        const input = document.getElementById("modal-input");
        const title = document.getElementById("modal-title");
        const msg = document.getElementById("modal-message");
        const btnConfirm = document.getElementById("modal-confirm");
        const btnCancel = document.getElementById("modal-cancel");
        const oldSelectSala = document.getElementById("modal-select-sala");
        if (oldSelectSala) oldSelectSala.remove();
        const oldAutocomplete = document.getElementById("modal-sugestoes");
        if (oldAutocomplete) oldAutocomplete.remove();
        input.oninput = null;
        title.textContent = titulo;
        msg.innerHTML = mensagem;
        input.value = valorAtual;
        const wrapper = document.querySelector('#modal .modal-input-wrapper');
        const linkHistorico = document.getElementById('link-historico');
        linkHistorico.style.display = 'none';

        if (!autocompletePacientes && titulo !== "Novo nome do paciente:" && !titulo.startsWith("Paciente:")) {
             if (titulo === "Remover Aluno") { wrapper.style.display = "block"; } else { wrapper.style.display = "none"; }
        } else { wrapper.style.display = "block"; }
        if (carregarSalas) {
            const selectSalas = document.createElement("select");
            selectSalas.id = "modal-select-sala";
            selectSalas.innerHTML = "<option value=''>Carregando salas...</option>";
            wrapper.insertAdjacentElement("afterend", selectSalas);
            try {
                const res = await fetch('buscar_salas.php');
                const salas = await res.json();
                selectSalas.innerHTML = "<option value=''>Selecione uma sala</option>";
                salas.forEach(sala => { selectSalas.innerHTML += `<option value="${sala.id}">${sala.nome}</option>`; });
            } catch(error) { console.error("Erro ao buscar salas:", error); selectSalas.innerHTML = "<option value=''>Erro ao carregar</option>"; }
        }
        const fecharModal = () => {
            modal.style.display = "none";
            btnConfirm.onclick = null;
            btnCancel.onclick = null;
            input.oninput = null; 
            const ul = document.getElementById("modal-sugestoes"); if (ul) ul.remove();
            const select = document.getElementById("modal-select-sala"); if (select) select.remove();
        };
        btnConfirm.onclick = () => {
            const valorInput = input.value.trim();
            let valorSala = null;
            if (carregarSalas) {
                const select = document.getElementById("modal-select-sala");
                if (!select.value) { 
                    Swal.fire({icon: 'warning', title: 'Atenção', text: 'Por favor, selecione uma sala.'});
                    return; 
                }
                valorSala = select.value;
            }
            callback(valorInput, valorSala); 
            fecharModal();
        };
        btnCancel.onclick = fecharModal;
        if (autocompletePacientes) {
            linkHistorico.style.display = 'block';
            linkHistorico.onclick = (e) => {
                e.preventDefault();
                const nomePaciente = input.value;
                if(nomePaciente) {
                    abrirModalHistorico(nomePaciente);
                } else {
                    Swal.fire('Atenção', 'Digite o nome de um paciente para ver o histórico.', 'info');
                }
            };
            let pacientes = [];
            input.oninput = async (e) => {
                const valor = e.target.value.toLowerCase();
                let ul = document.getElementById("modal-sugestoes");
                if (!ul) { ul = document.createElement("ul"); ul.id = "modal-sugestoes"; wrapper.appendChild(ul); }
                if (!valor) { ul.innerHTML = ""; return; }
                if (pacientes.length === 0) { const res = await fetch('pacientes.php'); pacientes = await res.json(); }
                const filtrados = pacientes.filter(p => p.toLowerCase().includes(valor));
                ul.innerHTML = "";
                if(filtrados.length === 0) { ul.remove(); return; }
                filtrados.forEach(nome => {
                    const li = document.createElement("li");
                    li.textContent = nome;
                    li.onclick = () => { input.value = nome; ul.remove(); };
                    ul.appendChild(li);
                });
            };
        }
        modal.style.display = "flex";
        if(wrapper.style.display !== "none") input.focus();
    }

    async function abrirModalHistorico(nomePaciente) {
        const modal = document.getElementById("modal-historico");
        const title = document.getElementById("modal-historico-title");
        const body = document.getElementById("modal-historico-body");
        const btnFechar = document.getElementById("modal-historico-fechar");
        title.textContent = `Histórico de: ${nomePaciente}`;
        body.innerHTML = `<div class="loader-container"><div class="loader"></div></div>`;
        modal.style.display = "flex";
        btnFechar.onclick = () => {
            modal.style.display = "none";
        };
        try {
            const response = await fetch(`buscar_historico_paciente.php?paciente=${encodeURIComponent(nomePaciente)}`);
            const result = await response.json();
            if (result.success) {
                if (result.historico.length > 0) {
                    let tabelaHTML = `<table class="tabela-gerenciamento" style="width: 100%; margin-top: 0;">
                        <thead><tr><th>Data</th><th>Hora</th><th>Aluno</th><th>Sala</th></tr></thead>
                        <tbody>`;
                    result.historico.forEach(ag => {
                        const dataFormatada = new Date(ag.data + 'T00:00:00').toLocaleDateString('pt-BR');
                        const horaFormatada = ag.hora.substring(0, 5);
                        tabelaHTML += `<tr>
                            <td>${dataFormatada}</td>
                            <td>${horaFormatada}</td>
                            <td>${ag.aluno_nome}</td>
                            <td>${ag.sala_nome}</td>
                        </tr>`;
                    });
                    tabelaHTML += `</tbody></table>`;
                    body.innerHTML = tabelaHTML;
                } else {
                    body.innerHTML = "Nenhum agendamento encontrado para este paciente.";
                }
            } else {
                body.innerHTML = `Erro ao buscar histórico: ${result.message}`;
            }
        } catch (error) {
            console.error("Erro ao buscar histórico:", error);
            body.innerHTML = "Não foi possível conectar ao servidor para buscar o histórico.";
        }
    }
    
    // ========== LÓGICA DA AGENDA ==========
    const container = document.createElement("div");
    container.classList.add("container");
    const botoesDiv = document.createElement("div");
    botoesDiv.classList.add("botao-container");
    let alunos = [];
    let agendamentos = {};

    function salvarAlunosNaMemoria() {
        localStorage.setItem('alunosVisiveis', JSON.stringify(alunos));
    }
    
    function renderizarCardAluno(aluno) {
        if (!agendamentos[aluno]) agendamentos[aluno] = {};
        const card = document.createElement("div");
        card.classList.add("card");
        card.id = `card-${aluno.replace(/\s+/g, '-')}`;
        const nome = document.createElement("h3");
        nome.textContent = aluno;
        card.appendChild(nome);
        const calendario = document.createElement("input");
        calendario.type = "date";
        calendario.classList.add("calendario");

        // Pega a data de hoje no formato YYYY-MM-DD
        const hoje = new Date();
        const offset = hoje.getTimezoneOffset();
        const hojeLocal = new Date(hoje.getTime() - (offset*60*1000));
        const hojeFormatado = hojeLocal.toISOString().split('T')[0];
        
        // Define a data mínima como hoje
        calendario.min = hojeFormatado;
        // Define o valor inicial do calendário como hoje
        calendario.value = hojeFormatado; 

        const horariosDiv = document.createElement("div");
        horariosDiv.classList.add("horarios-div");
        
        calendario.addEventListener("change", async () => {
            const dataSelecionada = calendario.value;
            if (!dataSelecionada) return;
            horariosDiv.innerHTML = `<div class="loader-container"><div class="loader"></div></div>`;
            try {
                const response = await fetch(`buscar_agendamentos.php?aluno_nome=${encodeURIComponent(aluno)}&data=${dataSelecionada}`);
                const agendamentosDoDia = await response.json();
                if (!agendamentos[aluno]) agendamentos[aluno] = {};
                agendamentos[aluno][dataSelecionada] = agendamentosDoDia;
                gerarHorarios(aluno, dataSelecionada, horariosDiv);
            } catch (error) {
                console.error("Erro ao buscar agendamentos:", error);
                horariosDiv.innerHTML = '<h4>Erro ao carregar agendamentos. Tente novamente.</h4>';
            }
        });
        
        card.appendChild(calendario);
        card.appendChild(horariosDiv);
        container.appendChild(card);
        
        // Simula o evento 'change' para carregar a agenda do dia de hoje automaticamente
        calendario.dispatchEvent(new Event('change'));
    }
    
    function gerarHorarios(aluno, data, horariosDiv) {
        if (!data) return;
        const dataFormatada = new Date(data + "T00:00:00");
        const dataTexto = dataFormatada.toLocaleDateString("pt-BR");
        horariosDiv.innerHTML = `<h4>Horários para ${dataTexto}</h4>`;
        const horarios = ["09:00", "10:00", "11:00", "12:00", "13:00", "14:00", "15:00", "16:00", "17:00", "18:00", "19:00", "20:00"];
        if (!agendamentos[aluno] || !agendamentos[aluno][data]) {
             if(!agendamentos[aluno]) agendamentos[aluno] = {};
             agendamentos[aluno][data] = {};
        }
        horarios.forEach(hora => {
            const linha = document.createElement("div");
            linha.classList.add("linha-horario");
            const btn = document.createElement("button");
            btn.innerText = hora;
            btn.classList.add("btn-horario");
            const pacienteSpan = document.createElement("span");
            pacienteSpan.classList.add("paciente");
            let agendamentoAtual = agendamentos[aluno][data][hora];
            if (agendamentoAtual) {
                btn.classList.add("ocupado");
                const infoTexto = document.createTextNode(`Paciente: ${agendamentoAtual.paciente} (Sala: ${agendamentoAtual.sala})`);
                const statusBadge = document.createElement('span');
                const statusClass = `status-${agendamentoAtual.status.toLowerCase().replace(' ', '-')}`;
                statusBadge.className = `status-badge ${statusClass}`;
                statusBadge.textContent = agendamentoAtual.status;
                pacienteSpan.innerHTML = '';
                pacienteSpan.appendChild(infoTexto);
                pacienteSpan.appendChild(statusBadge);
            } else {
                pacienteSpan.innerHTML = '';
            }
            
            const atualizarStatusUI = (novoStatus, limparSlot = false) => {
                if(limparSlot) {
                    delete agendamentos[aluno][data][hora];
                    agendamentoAtual = undefined;
                    pacienteSpan.textContent = "";
                    btn.classList.remove("ocupado");
                } else {
                    agendamentoAtual.status = novoStatus;
                    const statusBadge = pacienteSpan.querySelector('.status-badge');
                    const statusClass = `status-${novoStatus.toLowerCase().replace(' ', '-')}`;
                    statusBadge.className = `status-badge ${statusClass}`;
                    statusBadge.textContent = novoStatus;
                }
            };

            const mudarStatus = (novoStatus, limparSlot = false) => {
                const formData = new FormData();
                formData.append('aluno_nome', aluno);
                formData.append('data', data);
                formData.append('hora', hora + ':00');
                formData.append('novo_status', novoStatus);
                fetch('atualizar_status_agendamento.php', { method: 'POST', body: formData })
                .then(res => res.json()).then(result => {
                    if(result.success) {
                        atualizarStatusUI(novoStatus, limparSlot);
                        Swal.fire({ toast: true, position: 'bottom-end', icon: 'success', title: result.message, showConfirmButton: false, timer: 2000, timerProgressBar: true });
                    } else {
                        Swal.fire('Erro!', result.message, 'error');
                    }
                }).catch(err => Swal.fire('Erro de Conexão', 'Não foi possível se comunicar com o servidor.', 'error'));
            };
            
            btn.onclick = () => {
                if (!agendamentoAtual) { 
                    abrirModal("Agendar horário", `Aluno: ${aluno}<br>Data: ${data} Hora: ${hora}`, "", async (nomePaciente, salaId) => {
                        if (nomePaciente && salaId) {
                            const formData = new FormData();
                            formData.append('aluno_nome', aluno);
                            formData.append('paciente_nome', nomePaciente);
                            formData.append('data', data);
                            formData.append('hora', hora + ':00');
                            formData.append('sala_id', salaId);
                            try {
                                const response = await fetch('salvar_agendamento.php', { method: 'POST', body: formData });
                                const result = await response.json();
                                if (result.success) {
                                    const novoAgendamento = { paciente: nomePaciente, sala: result.sala_nome, status: 'Agendado' };
                                    agendamentos[aluno][data][hora] = novoAgendamento;
                                    agendamentoAtual = novoAgendamento;
                                    const infoTexto = document.createTextNode(`Paciente: ${novoAgendamento.paciente} (Sala: ${novoAgendamento.sala})`);
                                    const statusBadge = document.createElement('span');
                                    const statusClass = `status-${novoAgendamento.status.toLowerCase()}`;
                                    statusBadge.className = `status-badge ${statusClass}`;
                                    statusBadge.textContent = novoAgendamento.status;
                                    pacienteSpan.innerHTML = '';
                                    pacienteSpan.appendChild(infoTexto);
                                    pacienteSpan.appendChild(statusBadge);
                                    btn.classList.add("ocupado");
                                    Swal.fire({ toast: true, position: 'bottom-end', icon: 'success', title: result.message, showConfirmButton: false, timer: 3000, timerProgressBar: true });
                                } else { 
                                    Swal.fire({ icon: 'error', title: 'Oops...', text: result.message });
                                }
                            } catch (error) { 
                                console.error("Erro na requisição:", error); 
                                Swal.fire({ icon: 'error', title: 'Erro de Conexão', text: 'Não foi possível conectar ao servidor.' });
                            }
                        }
                    }, true, true);
                } else { 
                    Swal.fire({
                        title: `Paciente: ${agendamentoAtual.paciente}`,
                        html: `Status atual: <span class="status-badge status-${agendamentoAtual.status.toLowerCase().replace(' ', '-')}">${agendamentoAtual.status}</span>`,
                        showCloseButton: true,
                        showCancelButton: false,
                        focusConfirm: false,
                        showDenyButton: true,
                        confirmButtonText: '✔️ Realizado',
                        confirmButtonColor: '#28a745',
                        denyButtonText: '⚠️ Falta',
                        denyButtonColor: '#ffc107',
                        customClass: {
                            confirmButton: 'swal-btn-confirm-text-black',
                            denyButton: 'swal-btn-deny-text-black',
                        },
                        footer: `
                            <button id="swal-btn-editar" class="swal2-confirm swal2-styled" style="background-color: #17a2b8;">✏️ Editar</button>
                            <button id="swal-btn-cancelar" class="swal2-confirm swal2-styled" style="background-color: #dc3545;">❌ Cancelar Agendamento</button>
                        `
                    }).then((result) => {
                        if (result.isConfirmed) {
                            mudarStatus('Realizado');
                        } else if (result.isDenied) {
                            mudarStatus('Falta');
                        }
                    });
                    
                    document.getElementById('swal-btn-editar').addEventListener('click', () => {
                        Swal.close();
                        abrirModalEdicao(aluno, data, hora, agendamentoAtual, (editResult) => {
                            const agendamentoEditado = { paciente: editResult.novo_paciente_nome, sala: editResult.nova_sala_nome, status: agendamentoAtual.status };
                            agendamentos[aluno][data][hora] = agendamentoEditado;
                            agendamentoAtual = agendamentoEditado;
                            const infoTexto = document.createTextNode(`Paciente: ${agendamentoEditado.paciente} (Sala: ${agendamentoEditado.sala})`);
                            const statusBadge = pacienteSpan.querySelector('.status-badge');
                            pacienteSpan.innerHTML = '';
                            pacienteSpan.appendChild(infoTexto);
                            pacienteSpan.appendChild(statusBadge);
                            Swal.fire({ toast: true, position: 'bottom-end', icon: 'success', title: editResult.message, showConfirmButton: false, timer: 3000, timerProgressBar: true });
                        });
                    });

                    document.getElementById('swal-btn-cancelar').addEventListener('click', () => {
                        Swal.close();
                        Swal.fire({
                            title: 'Tem certeza?',
                            text: "O horário ficará vago para outro paciente.",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#d33',
                            cancelButtonText: 'Voltar',
                            confirmButtonText: 'Sim, cancelar'
                        }).then((confirmationResult) => {
                            if (confirmationResult.isConfirmed) {
                                mudarStatus('Cancelado', true);
                            }
                        });
                    });
                }
            };
            linha.appendChild(btn);
            linha.appendChild(pacienteSpan);
            horariosDiv.appendChild(linha);
        });
    }

    async function abrirModalEdicao(aluno, data, hora, agendamentoAtual, callbackSucesso) {
        const modal = document.getElementById("modal-edicao");
        const msg = document.getElementById("modal-edicao-message");
        const pacienteInput = document.getElementById("modal-edicao-paciente-input");
        const salaSelect = document.getElementById("modal-edicao-sala-select");
        const btnConfirm = document.getElementById("modal-edicao-confirm");
        const btnCancel = document.getElementById("modal-edicao-cancel");
        const wrapper = document.querySelector('#modal-edicao .modal-input-wrapper');
        pacienteInput.oninput = null;
        msg.innerHTML = `Aluno: ${aluno}<br>Data: ${data} Hora: ${hora}`;
        pacienteInput.value = agendamentoAtual.paciente;
        const linkHistoricoEdicao = document.getElementById('link-historico-edicao');
        linkHistoricoEdicao.onclick = (e) => {
            e.preventDefault();
            abrirModalHistorico(pacienteInput.value);
        };
        salaSelect.innerHTML = "<option value=''>Carregando...</option>";
        try {
            const res = await fetch('buscar_salas.php');
            const salas = await res.json();
            salaSelect.innerHTML = "";
            salas.forEach(sala => {
                salaSelect.innerHTML += `<option value="${sala.id}">${sala.nome}</option>`;
            });
        } catch(e) {
            salaSelect.innerHTML = "<option value=''>Erro ao carregar salas</option>";
        }
        let pacientes = [];
        pacienteInput.oninput = async (e) => {
            const valor = e.target.value.toLowerCase();
            let ul = document.getElementById("modal-sugestoes");
            if (!ul) { 
                ul = document.createElement("ul"); 
                ul.id = "modal-sugestoes"; 
                wrapper.appendChild(ul); 
            }
            if (!valor) { ul.innerHTML = ""; return; }
            if (pacientes.length === 0) { const res = await fetch('pacientes.php'); pacientes = await res.json(); }
            const filtrados = pacientes.filter(p => p.toLowerCase().includes(valor));
            ul.innerHTML = "";
            if(filtrados.length === 0) { ul.remove(); return; }
            filtrados.forEach(nome => {
                const li = document.createElement("li");
                li.textContent = nome;
                li.onclick = () => { pacienteInput.value = nome; ul.remove(); };
                ul.appendChild(li);
            });
        };
        modal.style.display = "flex";
        const fecharElimpar = () => {
            const ul = document.getElementById("modal-sugestoes"); if (ul) ul.remove();
            pacienteInput.oninput = null;
            modal.style.display = "none";
        };
        btnConfirm.onclick = () => {
            const novoPaciente = pacienteInput.value.trim();
            const novaSalaId = salaSelect.value;
            if (!novoPaciente || !novaSalaId) {
                Swal.fire({icon: 'warning', title: 'Atenção', text: 'Por favor, preencha o nome do paciente e selecione uma sala.'});
                return;
            }
            const formData = new FormData();
            formData.append('aluno_nome', aluno);
            formData.append('data', data);
            formData.append('hora', hora + ':00');
            formData.append('novo_paciente_nome', novoPaciente);
            formData.append('nova_sala_id', novaSalaId);
            fetch('editar_agendamento.php', { method: 'POST', body: formData })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        callbackSucesso(result);
                        fecharElimpar();
                    } else {
                        Swal.fire({ icon: 'error', title: 'Oops...', text: "Erro ao editar: " + result.message });
                    }
                })
                .catch(error => {
                    console.error("Erro na edição:", error);
                    Swal.fire({ icon: 'error', title: 'Erro de Conexão', text: 'Não foi possível conectar ao servidor para editar.' });
                });
        };
        btnCancel.onclick = fecharElimpar;
    }
    
    function adicionarAluno() {
        fetch('usuarios.php')
            .then(res => res.json())
            .then(listaAlunos => {
                const opcoes = listaAlunos.filter(a => !alunos.includes(a));
                if (opcoes.length === 0) { Swal.fire('Atenção', 'Todos os alunos já foram adicionados.', 'info'); return; }
                const select = document.createElement("select");
                opcoes.forEach(a => {
                    const opt = document.createElement("option");
                    opt.value = a; opt.textContent = a; select.appendChild(opt);
                });
                abrirModal("Adicionar Aluno", "", "", () => {});
                const wrapper = document.querySelector('#modal .modal-input-wrapper');
                wrapper.style.display = "none";
                const modalContent = wrapper.parentElement;
                const oldSelect = document.getElementById("modal-select");
                if(oldSelect) oldSelect.remove();
                select.id = "modal-select";
                modalContent.insertBefore(select, document.getElementById("modal-message").nextSibling);
                const btnConfirm = document.getElementById("modal-confirm");
                btnConfirm.onclick = () => {
                    const nomeSelecionado = select.value;
                    if (nomeSelecionado) {
                        alunos.push(nomeSelecionado);
                        renderizarCardAluno(nomeSelecionado); 
                        salvarAlunosNaMemoria();
                    }
                    modal.style.display = "none";
                    select.remove();
                };
            });
    }

    function removerAluno() {
        if (alunos.length === 0) { Swal.fire('Atenção', 'Não há alunos para remover.', 'info'); return; }
        const select = document.createElement("select");
        alunos.forEach(a => {
            const opt = document.createElement("option");
            opt.value = a; opt.textContent = a; select.appendChild(opt);
        });
        abrirModal("Remover Aluno", "", "", () => {}, false);
        const wrapper = document.querySelector('#modal .modal-input-wrapper');
        wrapper.style.display = "none";
        const modalContent = wrapper.parentElement;
        const oldSelect = document.getElementById("modal-select");
        if(oldSelect) oldSelect.remove();
        select.id = "modal-select";
        modalContent.insertBefore(select, document.getElementById("modal-message").nextSibling);
        const btnConfirm = document.getElementById("modal-confirm");
        btnConfirm.onclick = () => {
            const nomeSelecionado = select.value;
            if (nomeSelecionado) {
                alunos = alunos.filter(a => a !== nomeSelecionado);
                const cardParaRemover = document.getElementById(`card-${nomeSelecionado.replace(/\s+/g, '-')}`);
                if (cardParaRemover) {
                    cardParaRemover.remove();
                }
                salvarAlunosNaMemoria();
            }
            modal.style.display = "none";
            select.remove();
        };
    }

    const btnAdd = document.createElement("button");
    btnAdd.textContent = "Adicionar Aluno";
    btnAdd.onclick = adicionarAluno;
    const btnRemover = document.createElement("button");
    btnRemover.textContent = "Remover Aluno";
    btnRemover.onclick = removerAluno;
    botoesDiv.appendChild(btnAdd);
    botoesDiv.appendChild(btnRemover);
    const header = document.querySelector(".cabecalho");
    
    if (header) {
        header.insertAdjacentElement("afterend", botoesDiv);
    } else {
        document.body.appendChild(botoesDiv);
    }
    document.body.appendChild(container);

    function carregarAlunosDaMemoria() {
        const alunosSalvos = localStorage.getItem('alunosVisiveis');
        if (alunosSalvos) {
            alunos = JSON.parse(alunosSalvos);
            container.innerHTML = ""; 
            alunos.forEach(aluno => renderizarCardAluno(aluno));
        }
    }

    carregarAlunosDaMemoria();
});
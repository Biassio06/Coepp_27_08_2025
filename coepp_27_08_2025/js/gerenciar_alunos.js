document.addEventListener('DOMContentLoaded', function() {
    // Seleciona o corpo da tabela para observar os cliques
    const tabelaCorpo = document.querySelector('.tabela-gerenciamento tbody');

    // Usamos 'event delegation' para não precisar adicionar um listener para cada botão
    tabelaCorpo.addEventListener('click', function(event) {
        // Verifica se o que foi clicado foi um botão com a classe 'btn-acao'
        if (event.target.classList.contains('btn-acao')) {
            const botao = event.target;
            const idUsuario = botao.dataset.id;
            const acao = botao.dataset.acao;
            const nomeAluno = botao.closest('tr').querySelector('td').textContent;

            if (confirm(`Tem certeza que deseja ${acao} o aluno "${nomeAluno}"?`)) {
                // Prepara os dados para enviar via fetch
                const formData = new FormData();
                formData.append('id_usuario', idUsuario);
                formData.append('acao', acao);

                fetch('gerenciar_aluno_status.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        alert(result.message);
                        // Atualiza a interface sem recarregar a página
                        atualizarLinhaAluno(botao, acao);
                    } else {
                        alert('Erro: ' + result.message);
                    }
                })
                .catch(error => {
                    console.error('Erro na requisição:', error);
                    alert('Não foi possível conectar ao servidor.');
                });
            }
        }
    });

    function atualizarLinhaAluno(botao, acaoRealizada) {
        const linha = botao.closest('tr');
        const statusCelula = linha.querySelector('td:nth-child(3)');

        if (acaoRealizada === 'desativar') {
            // Atualiza o status para Inativo
            statusCelula.textContent = 'Inativo';
            statusCelula.className = 'status-inativo';
            // Muda o botão para Reativar
            botao.textContent = 'Reativar';
            botao.className = 'btn-acao btn-reativar';
            botao.dataset.acao = 'reativar';
        } else { // se a ação foi 'reativar'
            // Atualiza o status para Ativo
            statusCelula.textContent = 'Ativo';
            statusCelula.className = 'status-ativo';
            // Muda o botão para Desativar
            botao.textContent = 'Desativar';
            botao.className = 'btn-acao btn-desativar';
            botao.dataset.acao = 'desativar';
        }
    }
});
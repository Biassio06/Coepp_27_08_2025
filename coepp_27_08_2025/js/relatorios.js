document.addEventListener('DOMContentLoaded', function() {
    const btnGerar = document.getElementById('btn-gerar-relatorio');
    const dataInicioInput = document.getElementById('data-inicio');
    const dataFimInput = document.getElementById('data-fim');
    const resultadoDiv = document.getElementById('resultado-relatorio');

    btnGerar.addEventListener('click', function() {
        const dataInicio = dataInicioInput.value;
        const dataFim = dataFimInput.value;

        // Validação simples para ver se as datas foram preenchidas
        if (!dataInicio || !dataFim) {
            Swal.fire({
                icon: 'warning',
                title: 'Atenção',
                text: 'Por favor, selecione a data de início e a data de fim.'
            });
            return;
        }

        // Mostra o spinner de carregamento
        resultadoDiv.innerHTML = `<div class="loader-container"><div class="loader"></div></div>`;

        // Chama o script PHP, passando as datas como parâmetros na URL
        fetch(`gerar_relatorio_alunos.php?inicio=${dataInicio}&fim=${dataFim}`)
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    // Se o PHP retornou sucesso, monta a tabela de resultados
                    montarTabela(result.dados);
                } else {
                    // Se o PHP retornou um erro
                    resultadoDiv.innerHTML = `<p style="color: red;">${result.message}</p>`;
                }
            })
            .catch(error => {
                console.error("Erro na requisição do relatório:", error);
                resultadoDiv.innerHTML = `<p style="color: red;">Não foi possível gerar o relatório. Tente novamente.</p>`;
            });
    });

    function montarTabela(dados) {
        if (dados.length === 0) {
            resultadoDiv.innerHTML = "<p>Nenhum atendimento encontrado para o período selecionado.</p>";
            return;
        }

        let tabelaHTML = `
            <table>
                <thead>
                    <tr>
                        <th>Aluno</th>
                        <th>Total de Atendimentos</th>
                    </tr>
                </thead>
                <tbody>
        `;

        dados.forEach(item => {
            tabelaHTML += `
                <tr>
                    <td>${item.nome}</td>
                    <td>${item.total_atendimentos}</td>
                </tr>
            `;
        });

        tabelaHTML += `
                </tbody>
            </table>
        `;
        
        resultadoDiv.innerHTML = tabelaHTML;
    }
});
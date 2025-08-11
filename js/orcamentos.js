document.addEventListener('DOMContentLoaded', () => {
    const formOrcamento = document.getElementById('form-orcamento');
    const hiddenOrcamentoId = document.getElementById('orcamento-id');
    const selectCategoria = document.getElementById('categoria-orcamento');
    const inputValor = document.getElementById('valor-orcamento');
    const listaOrcamentos = document.getElementById('lista-orcamentos');
    const formTitle = document.getElementById('form-title-orcamento');
    const saveButton = document.getElementById('btn-salvar-orcamento');
    let orcamentosData = [];

    const resetForm = () => {
        formOrcamento.reset();
        hiddenOrcamentoId.value = '';
        formTitle.innerHTML = '<i class="fas fa-bullseye"></i> Meus Orçamentos';
        saveButton.textContent = 'Salvar Orçamento';
        selectCategoria.disabled = false;
    };

    const carregarCategorias = () => {
        fetch('buscar_categorias.php')
            .then(res => res.json())
            .then(data => {
                selectCategoria.innerHTML = '<option value="">Selecione uma categoria</option>';
                if (data.despesa) {
                    data.despesa.forEach(cat => {
                        const option = document.createElement('option');
                        option.value = cat.id;
                        option.textContent = cat.nome;
                        selectCategoria.appendChild(option);
                    });
                }
            });
    };

    const carregarOrcamentos = () => {
        fetch('buscar_orcamento.php')
            .then(res => res.json())
            .then(data => {
                orcamentosData = data;
                listaOrcamentos.innerHTML = '';
                if (data.length === 0) {
                    listaOrcamentos.innerHTML = '<p style="text-align: center; color: var(--text-secondary);">Nenhum orçamento definido para este mês.</p>';
                    return;
                }
                data.forEach(orc => {
                    const percentualGasto = (orc.valor_limite > 0) ? (orc.total_gasto / orc.valor_limite) * 100 : 0;
                    let pBarClass = 'progress-bar';
                    if (percentualGasto > 75 && percentualGasto <= 100) pBarClass += ' warning';
                    else if (percentualGasto > 100) pBarClass += ' danger';
                    const itemHTML = `<div class="orcamento-item"><div class="orcamento-item-header"><div class="orcamento-info"><span class="orcamento-categoria-nome">${orc.categoria_nome}</span><div class="orcamento-valores"><span class="orcamento-gasto">R$ ${parseFloat(orc.total_gasto).toFixed(2).replace('.', ',')}</span> / R$ ${parseFloat(orc.valor_limite).toFixed(2).replace('.', ',')}</div></div><div class="orcamento-acoes"><button class="btn-edit" data-id="${orc.id}" title="Editar"><i class="fas fa-edit"></i></button><button class="btn-delete" data-id="${orc.id}" title="Excluir"><i class="fas fa-trash-can"></i></button></div></div><div class="progress-bar-container"><div class="${pBarClass}" style="width: ${Math.min(percentualGasto, 100)}%;"></div></div></div>`;
                    listaOrcamentos.innerHTML += itemHTML;
                });
            });
    };
    
    formOrcamento.addEventListener('submit', (e) => {
        e.preventDefault();
        const payload = {
            orcamento_id: hiddenOrcamentoId.value || null,
            categoria_id: selectCategoria.value,
            valor_limite: inputValor.value
        };
        fetch('salvar_orcamento.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) })
        .then(res => res.json())
        .then(data => {
            if (data.success) { resetForm(); carregarOrcamentos(); } 
            else { alert(data.message || "Erro ao salvar."); }
        });
    });

    listaOrcamentos.addEventListener('click', (e) => {
        const target = e.target.closest('button');
        if (!target) return;
        const orcamentoId = target.dataset.id;
        if (target.classList.contains('btn-edit')) {
            const orcamentoParaEditar = orcamentosData.find(o => o.id == orcamentoId);
            if (orcamentoParaEditar) {
                hiddenOrcamentoId.value = orcamentoParaEditar.id;
                selectCategoria.value = orcamentoParaEditar.categoria_id;
                inputValor.value = parseFloat(orcamentoParaEditar.valor_limite).toFixed(2);
                formTitle.innerHTML = `<i class="fas fa-edit"></i> Editando Orçamento`;
                saveButton.textContent = 'Atualizar Orçamento';
                selectCategoria.disabled = true;
                window.scrollTo(0, 0);
            }
        }
        if (target.classList.contains('btn-delete')) {
            if (confirm('Tem a certeza que quer excluir este orçamento?')) {
                fetch('excluir_orcamento.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ orcamento_id: orcamentoId }) })
                .then(res => res.json())
                .then(data => {
                    if (data.success) { carregarOrcamentos(); } 
                    else { alert(data.message || "Erro ao excluir."); }
                });
            }
        }
    });

    document.addEventListener('visibilitychange', () => { if (document.visibilityState === 'visible') { carregarOrcamentos(); } });
    carregarCategorias();
    carregarOrcamentos();
});
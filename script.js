let grafico;

// Função para carregar gastos
function carregarGastos() {
    $.get('listar.php', function(data){
        $('#tabela-gastos tbody').html(data.html);

        // Atualizar gráfico
        const categorias = {};
        data.gastos.forEach(g => {
            categorias[g.categoria] = (categorias[g.categoria] || 0) + parseFloat(g.valor);
        });

        const ctx = document.getElementById('grafico').getContext('2d');
        if(grafico) grafico.destroy();
        grafico = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: Object.keys(categorias),
                datasets: [{
                    data: Object.values(categorias),
                    backgroundColor: ['#FF9800','#2196F3','#9C27B0','#4CAF50','#607D8B']
                }]
            }
        });
    }, 'json');
}

// Adicionar gasto
$('#form-gasto').submit(function(e){
    e.preventDefault();
    $.post('adicionar_ajax.php', $(this).serialize(), function(){
        $('#form-gasto')[0].reset();
        carregarGastos();
    });
});

// Editar / Excluir com modal
let idAcao;
let tipoAcao;

$(document).on('click', '.btn-editar-ajax', function(){
    idAcao = $(this).data('id');
    tipoAcao = 'editar';
    $('#modal-text').text('Deseja editar este gasto?');
    $('#modal').show();
});

$(document).on('click', '.btn-excluir-ajax', function(){
    idAcao = $(this).data('id');
    tipoAcao = 'excluir';
    $('#modal-text').text('Deseja excluir este gasto?');
    $('#modal').show();
});

$('#cancelar').click(() => $('#modal').hide());

$('#confirmar').click(function(){
    if(tipoAcao === 'excluir'){
        $.post('excluir_ajax.php',{id:idAcao}, carregarGastos);
    } else if(tipoAcao === 'editar'){
        const novoValor = prompt('Digite o novo valor:');
        if(novoValor) $.post('editar_ajax.php',{id:idAcao, valor:novoValor}, carregarGastos);
    }
    $('#modal').hide();
});

// Carregar inicialmente
carregarGastos();

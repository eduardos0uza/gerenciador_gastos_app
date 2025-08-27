<?php
session_start();
if(!isset($_SESSION['usuario_id'])) header('Location: index.php');
require 'db.php';
?>

<h1>Bem-vindo!</h1>
<button onclick="logout()">Sair</button>

<input type="text" id="categoria" placeholder="Categoria" />
<input type="number" id="valor" placeholder="Valor" />
<input type="date" id="data" />
<input type="text" id="descricao" placeholder="Descrição (opcional)" />
<button onclick="adicionarGasto()">Adicionar Gasto</button>

<ul id="listaGastos"></ul>
<button onclick="mostrarPizza()">📊 Exibir Gráfico por Categoria</button>
<canvas id="graficoPizza"></canvas>
<canvas id="graficoLinha"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
async function adicionarGasto(){
    const categoria = document.getElementById('categoria').value;
    const valor = parseFloat(document.getElementById('valor').value);
    const data = document.getElementById('data').value;
    const descricao = document.getElementById('descricao').value;

    await fetch('add_gasto.php',{
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body:JSON.stringify({categoria,valor,data,descricao})
    });
    renderizar();
}

async function renderizar(){
    const resp = await fetch('get_gastos.php');
    const gastos = await resp.json();

    const lista = document.getElementById('listaGastos');
    lista.innerHTML='';
    gastos.forEach(g => lista.innerHTML += `<li>${g.data} - ${g.categoria} - R$${g.valor} (${g.descricao})</li>`);

    const porData = {};
    gastos.forEach(g => porData[g.data]=(porData[g.data]||0)+parseFloat(g.valor));

    const ctxLinha = document.getElementById('graficoLinha').getContext('2d');
    if(window.lineChart) window.lineChart.destroy();
    window.lineChart = new Chart(ctxLinha,{type:'line',
        data:{labels:Object.keys(porData),datasets:[{label:'Gastos por dia',data:Object.values(porData),borderColor:'#007bff',fill:false}]} });
}

async function mostrarPizza(){
    const resp = await fetch('get_gastos.php');
    const gastos = await resp.json();

    const categorias={};
    gastos.forEach(g => categorias[g.categoria]=(categorias[g.categoria]||0)+parseFloat(g.valor));

    const ctx = document.getElementById('graficoPizza').getContext('2d');
    if(window.pizzaChart) window.pizzaChart.destroy();
    window.pizzaChart = new Chart(ctx,{type:'pie',data:{labels:Object.keys(categorias),datasets:[{data:Object.values(categorias),backgroundColor:["#2563eb","#36a2eb","#f59e0b","#10b981","#ef4444","#8b5cf6"]}]}});
}

function logout(){window.location='logout.php';}
renderizar();
</script>
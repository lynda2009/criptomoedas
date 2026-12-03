
const criptomoedas = [
    { id: 1, nome: "Bitcoin", simbolo: "BTC", preco: 360000 },
    { id: 2, nome: "Ethereum", simbolo: "ETH", preco: 13000 },
    { id: 3, nome: "Solana", simbolo: "SOL", preco: 850 }
];

let saldo = 10000;

let carteira = [
    { id: 1, quantidade: 0.05 },
    { id: 2, quantidade: 1.5 },
    { id: 3, quantidade: 0 }
];

let transacoes = [];

const dinheiro = valor =>
    valor.toLocaleString("pt-BR", {
        style: "currency",
        currency: "BRL"
    });

function atualizarTela() {
    document.getElementById("saldo").textContent = dinheiro(saldo);

    document.getElementById("lista-criptomoedas").innerHTML =
        criptomoedas.map(m => `
            <tr>
                <td>${m.nome}</td>
                <td>${m.simbolo}</td>
                <td>${dinheiro(m.preco)}</td>
                <td><button class="acao" onclick="selecionarMoeda(${m.id})">Negociar</button></td>
            </tr>
        `).join("");

    document.getElementById("lista-carteira").innerHTML =
        carteira.map(item => {
            const moeda = criptomoedas.find(m => m.id === item.id);

            return `
                <tr>
                    <td>${moeda.nome}</td>
                    <td>${item.quantidade.toFixed(10)}</td>
                    <td>${dinheiro(moeda.preco)}</td>
                    <td>${dinheiro(item.quantidade * moeda.preco)}</td>
                </tr>
            `;
        }).join("");

    document.getElementById("total-ativos").textContent =
        carteira.filter(item => item.quantidade > 0).length;

    document.getElementById("lista-transacoes").innerHTML =
        transacoes.map(t => `
            <tr>
                <td>${t.nome}</td>
                <td>${t.tipo}</td>
                <td>${t.quantidade.toFixed(10)}</td>
                <td>${dinheiro(t.total)}</td>
            </tr>
        `).join("") || `
            <tr><td colspan="4">Nenhuma transação realizada.</td></tr>
        `;
}

function selecionarMoeda(id) {
    document.getElementById("criptomoeda").value = id;
    atualizarPreco();
    document.getElementById("operacoes").scrollIntoView();
}

function atualizarPreco() {
    const id = Number(document.getElementById("criptomoeda").value);
    const moeda = criptomoedas.find(m => m.id === id);

    document.getElementById("preco").value =
        moeda ? dinheiro(moeda.preco) : "";

    calcularTotal();
}

function calcularTotal() {
    const id = Number(document.getElementById("criptomoeda").value);
    const moeda = criptomoedas.find(m => m.id === id);
    const quantidade = Number(document.getElementById("quantidade").value);

    document.getElementById("valor-total").value =
        moeda && quantidade > 0
            ? dinheiro(moeda.preco * quantidade)
            : "";
}

document.getElementById("criptomoeda").innerHTML +=
    criptomoedas.map(m =>
        `<option value="${m.id}">${m.nome} (${m.simbolo})</option>`
    ).join("");

document.getElementById("criptomoeda").addEventListener("change", atualizarPreco);

document.getElementById("quantidade").addEventListener("input", calcularTotal);

document.getElementById("form-operacao").addEventListener("submit", function(e) {
    e.preventDefault();

    const id = Number(document.getElementById("criptomoeda").value);
    const tipo = document.getElementById("tipo").value;
    const quantidade = Number(document.getElementById("quantidade").value);

    const moeda = criptomoedas.find(m => m.id === id);
    const ativo = carteira.find(item => item.id === id);

    if (!moeda || !Number.isFinite(quantidade) || quantidade <= 0) {
        alert("Informe uma criptomoeda e quantidade válidas.");
        return;
    }

    const total = quantidade * moeda.preco;

    if (tipo === "compra") {
        if (total > saldo) {
            alert("Saldo insuficiente!");
            return;
        }

        saldo -= total;
        ativo.quantidade += quantidade;

    } else {
        if (quantidade > ativo.quantidade) {
            alert("Quantidade insuficiente na carteira!");
            return;
        }

        ativo.quantidade -= quantidade;
        saldo += total;
    }

    transacoes.push({
        nome: moeda.nome,
        tipo: tipo,
        quantidade: quantidade,
        total: total
    });

    atualizarTela();
    this.reset();
    atualizarPreco();

    alert("Operação demonstrativa realizada!");
});

document.getElementById("form-cadastro").addEventListener("submit", function(e) {
    e.preventDefault();
    alert("Cadastro demonstrativo. A integração com PHP será feita na próxima etapa.");
    this.reset();
});

atualizarTela();

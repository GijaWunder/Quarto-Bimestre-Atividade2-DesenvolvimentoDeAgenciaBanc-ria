<?php 

const CHEQUE_ESPECIAL = 500;
$clientes = []; //lista global

function cadastrarCliente(&$clientes): bool{

    global $clientes;

    $nome = readline('Informe seu nome: ');
    $cpf = readline('Informe seu CPF: ');

    //validar cliente
    if (isset($clientes[$cpf])) {
        print("Esse CPF já possui cadastro!\n");
        return false;
    }

    $clientes[$cpf] = [
        'nome' => $nome, 
        'cpf' => $cpf,
        'contas' => []
    ];

    return true;

}


function cadastrarConta(array &$clientes): bool{

    $cpf = readline("Informe seu CPF: \n");

    if(!isset($clientes[$cpf])){
        print("Cliente não encontrado! \n");
        return false;
    }

    $numConta = rand(10000, 100000);

    $clientes[$cpf]['contas'][$numConta] = [
        'saldo' => 0,
        'cheque_especial' => CHEQUE_ESPECIAL,
        'extrato' => []

    ];

    print("Conta criada com sucesso\n");
    print("O número da sua conta é: $numConta\n");
    return true;

}



function depositar(array &$clientes): bool{

    $cpf = readline("Informe seu CPF novamente: \n");

     if(!isset($clientes[$cpf])){
        print("CPF não encontrado! \n");
        return false;
    }

    $numConta = readline("Informe o número da sua conta: \n");

    if(!isset($clientes[$cpf]['contas'][$numConta])){
        print("Conta não encontrada! \n");
        return false;
    }

    $valorDeposito = (float) readline("Informe o valor do depósito: \n");

    if($valorDeposito <= 0){
        print("Valor de depósito inválido! \n");
        return false;

    }

    $clientes[$cpf]['contas'][$numConta]['saldo'] += $valorDeposito;

    $dataHora = date('d/m/Y H:i');
    print $clientes[$cpf]['contas'][$numConta]['extrato'][] = "Déposito de R$ $valorDeposito em $dataHora\n";

    print "Depósito realizado com sucesso! \n";
    return true;

}

function sacar(&$clientes): bool{

    $cpf = readline("Informe o seu CPF: \n");

    if(!isset($clientes[$cpf])){
        print("CPF não encontrado! \n");
        return false;
    }

    $conta = readline("Informe o numero da sua conta: \n");

    if(!isset($clientes[$cpf]['contas'][$conta])){
        print("Conta não encontrada! \n");
        return false;
    }

    $valorSaque = readline("Informe o valor do saque: \n");

    if ( $clientes[$cpf]['contas'][$conta]['saldo'] >= $valorSaque) {
        $clientes[$cpf]['contas'][$conta]['saldo'] -= $valorSaque;

    }

    $dataHora = date('d/m/Y H:i');
    print $clientes[$cpf]['contas'][$conta]['extrato'][] = "Saque de R$ $valorSaque em $dataHora\n";

    print "Saque realizado com sucesso! \n";
    return true;

}


function consultarSaldo(array &$clientes){
   $cpf = readline("Informe o seu CPF: \n");

    if(!isset($clientes[$cpf])){
        print("CPF não encontrado! \n");
        return false;
    }

    $numConta = readline("Informe o numero da sua conta: \n");

    if(!isset($clientes[$cpf]['contas'][$numConta])){
        print("Conta não encontrada! \n");
        return false;
    }


    if (isset($clientes[$cpf]['contas'][$numConta]['saldo'])) {
        $saldoAtual = $clientes[$cpf]['contas'][$numConta]['saldo'];
        echo "Saldo atual da conta $numConta: R$ " . number_format($saldoAtual, 2, ',', '.') . "\n";
    } else {
        echo "Conta não encontrada!\n";
    }
}


function extrato(array &$clientes){
    $cpf = readline("Informe o seu CPF: \n");

    if(!isset($clientes[$cpf])){
        print("CPF não encontrado! \n");
        return false;
    }

    $conta = readline("Informe o numero da sua conta: \n");

    if(!isset($clientes[$cpf]['contas'][$conta])){
        print("Conta não encontrada! \n");
        return false;
    }

    if(isset($clientes[$cpf]['contas'][$conta]['extrato'])) {
        echo "\nExtrato da conta $conta:\n";
        foreach ($clientes[$cpf]['contas'][$conta]['extrato'] as $posicao) {
            echo $posicao;
        }
    } else {
        echo "Conta não encontrada!\n";
    }

    return true;
}


function menu(){
    print("\n*********** MEU BANCO EM PHP ***********\n");
    print("| 1 - Cadastrar Cliente                |\n");
    print("| 2 - Cadastrar Conta                  |\n");
    print("| 3 - Depositar                        |\n");
    print("| 4 - Sacar                            |\n");
    print("| 5 - Consultar Saldo                  |\n");
    print("| 6 - Consultar Extrato                |\n");
    print("| 7 - Sair                             |\n");
    print("****************************************\n");

    print("Escolha uma opção: \n");

}

while(true){
   menu();

    $opcao = readline();

    switch ($opcao) {
        case '1':
            
            cadastrarCliente($clientes);
            break;

        case '2':
            cadastrarConta($clientes);
            break;

        case '3': 
            depositar($clientes);
            break;

        case '4':
            sacar($clientes);
            break;

        case '5':
            consultarSaldo($clientes);
            break;

        case '6':
            extrato($clientes);
            break;

        case '7':
            print('Obrigado por usar nosso banco!');
            die();
        
        default:
            print'Opção inválida!';
            break;
    }
}

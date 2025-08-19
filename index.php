<?php

//QUESTÃO 1
//sistema de climatização registra as temperaturas de forma consecutiva durante 5 horas

//variaveis

$temperatura_1 = 40;
$temperatura_2 = 30;
$temperatura_3 = 15;
$temperatura_4 = 24;
$temperatura_5 = 10;

$temperaturas = [$temperatura_1, $temperatura_2, $temperatura_3, $temperatura_4, $temperatura_5];

$soma = 0;

foreach ($temperaturas as $temp) {
    echo "Temperatura registrada: $temp °C<br>";

    if ($temp > 30){
        echo "Alerta: temperatura alta!<br><br>";
    } elseif ($temp < 15){
        echo "Alerta: temperatura baixa!";
    } else{
        echo "Temperatura noraml.<br><br>";
    }

    $soma += $temp;    
}

$media = $soma / count($temperaturas);
echo "Média das temperaturas: $media °C";


//QUESTÃO 2
//Uma escola deseja exibir a tabuada de um número 
//específico e informar se o resultado é par ou ímpar.

$base = 5;

for ($i = 1; $i <= 10; $i++) {
    $result = $base  * $i;

    echo "$base X $i = $result";

    if ($result % 2 == 0) {
        echo "Par<br>";
    } else {
        echo "Impar<br>";
    }
}

//QUESTÃO 3
//Uma loja deseja calcular o valor total de uma compra de 5 
//produtos com preços fixos definidos no código

$pro_1 = 10;
$pro_2 = 20;
$pro_3 = 30;
$pro_4 = 40;
$pro_5 = 50;
$v_base = 200;

$total = ($pro_1 + $pro_2 + $pro_3 + $pro_4 + $pro_5);

if ($total > $v_base) {
    $desconto = $total * 0.10;
    $geral = $total - $desconto;

    echo "Total da compra: R$ $total<br>";
    echo "Desconto aplicado: R$ $desconto<br>";
    echo "Valor final com desconto: R$ $geral<br>";
} else {
    echo "Total da compra: R$ $total";
}

//QUESTÃO 4
//- Um grupo de pessoas tem suas idades definidas no 
//código. O objetivo é classificar cada pessoa

$idade_1 =  10;
$idade_2 =  20;
$idade_3 =  30;
$idade_4 =  40;
$idade_5 =  50;

$idades = [$idade_1, $idade_2, $idade_3, $idade_4, $idade_5];

$crianca = 0;
$adolec = 0;
$adultos = 0;
$idosos = 0;

foreach ($idades as $idade) {
    echo "Idade: $idade ";

    if ($idade < 13) {
        echo "Crianca<br>";
        $crianca++;
    } elseif ($idade >= 13 && $idade <= 19){
        echo "Adolescente<br>";
        $adolec++;
    } elseif ($idade >= 20 && $idade <= 59){
        echo "Adultos<br>";
        $adultos++;
    } else{
        echo "Idoso<br>";
        $idosos++;
    } 

}

echo "<hr>";
echo "Quantidade de crianças: $crianca<br>";
echo "Quantidade de adolescente: $adolec<br>";
echo "Quantidade de adultos: $adultos<br>";
echo "Quantidade de idoso: $idosos<br>";
?>
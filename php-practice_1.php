<?php
// Q1 変数と文字列

$name = '樹';
echo '私の名前は 「'.$name.'」 です。';

// Q2 四則演算

$num = 5 * 4;
echo $num;
echo "\n";

$num = $num / 2;
echo $num;

// Q3 日付操作

date('y/ym/d　H:i:s');
echo '現在時刻は'.date('y/ym/d　H:i:s').'です。';


// Q4 条件分岐-1 if文

$device='mac';
 if($device === 'windows'){
      echo '使用OSはwindowsです。';
 }else{
     if($device === 'mac'){
     echo '使用OSはmacです。';
 }else{
     echo'どちらでもありません。';
 } 
 }

// Q5 条件分岐-2 三項演算子
$age=15;
echo ($age<18)?'未成年です。':'成人です';


// Q6 配列
$kanto=['栃木','千葉','神奈川'];
echo $kanto[0].'県と'.$kanto[1].'県は関東地方の都道府県です。';



// Q7 連想配列-1

    $area=['東京都'=>'新宿区','神奈川県'=>'横浜市','千葉県'=>'千葉市','埼玉県'=>'さいたま市',
'栃木県'=>'宇都宮市','群馬県'=>'前橋市','茨城県'=>'水戸市'];
foreach($area as $value){
    echo $value;
    echo "\n";
}

// Q8 連想配列-2

$area=['東京都'=>'新宿区','神奈川県'=>'横浜市','千葉県'=>'千葉市','埼玉県'=>'さいたま市',
'栃木県'=>'宇都宮市','群馬県'=>'前橋','茨城権'=>'水戸市'];
foreach($area as $key => $value){
    if($key === '埼玉県'){
      echo $key.'の県庁所在地は、'. $value.'です。';   
    }
}

// Q9 連想配列-3

$area=['東京都'=>'新宿区','神奈川県'=>'横浜市','千葉県'=>'千葉市','埼玉県'=>'さいたま市',
'栃木県'=>'宇都宮市','群馬県'=>'前橋','茨城県'=>'水戸市','愛知県'=>'名古屋市','大阪府'=>'大阪市'];
$kanto=['東京都','神奈川県','千葉県','埼玉県','栃木県','群馬県','茨城県'];
foreach($area as $key => $value){
    if(in_array($key,$kanto)){
        echo $key. 'の県庁所在地は、'. $value. 'です。';
         echo "\n";
    }else {
        echo '関東地方ではありません';
         echo "\n";// code...
    }
    };


// Q10 関数-1

function hello ($name){

    echo $name .'さん、こんにちは。';
}

echo hello('金谷');
echo hello('安藤');


// Q11 関数-2
function calcTaxInPrice($price){
    return $price + ($price * 0.1);
}
$price = 1000; 
echo $price . '円の商品の税込価格は' . calcTaxInPrice($price) . '円です。';


// Q12 関数とif文


function distinguishNum($num)
{
    if ($num % 2 === 1) {
        return $num . 'は奇数です。';
    } else {
        return $num . 'は偶数です。';
    }
}

echo distinguishNum(11);
echo "\n";
echo distinguishNum(24);


// Q13 関数とswitch文

function evaluateGrade($gread){
    switch ($gread) {
        case 'A':
        case 'B':
            return'合格です。';
        case 'C':
            return '合格ですが追加課題があります。';
        case 'D':
            return '不合格です。';
        default:
            return'判定不明です。講師に問い合わせてください。';
    }
}

echo evaluateGrade('A');
echo '\n';
echo evaluateGrade('D');
?>
<?php
  //直接のページ遷移を阻止
  $request = isset($_SERVER['HTTP_X_REQUESTED_WITH']) ? strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) : '';

  if($request !== 'xmlhttprequest') exit;

  //DBへの接続
  if (!defined('DBconnect')) {
      define('DBconnect', '../DBcommon/DBconnect.php');
  }
  // DB接続用
  include_once(DBconnect);

  $school_id = $_POST['school_id'];

  if($school_id == "")
  {
    $model_list = array();
    $model_list[""] = "選択して下さい";
  }
  else
  {

    $sql = $pdo->prepare ( 'select UpperFLG from tbschool where SchCode=? and UpdSts<>? and Schcode < 1000' );
    $sql->execute([$school_id,'9']);

    $model_list = array();
    $model_list[""] = "選択して下さい";

    foreach ( $sql->fetchAll () as $row ) {
       if($row['UpperFLG'])
       {
        $model_list["1年"] = "1年";
        $model_list["2年"] = "2年";
        $model_list["3年"] = "3年";
        $model_list["4年"] = "4年";
        $model_list["5年"] = "5年";
        $model_list["6年"] = "6年";
       }
       else
       {
        $model_list["1年"] = "1年";
        $model_list["2年"] = "2年";
        $model_list["3年"] = "3年";

	if ($school_id == '0012') {
	        $model_list["4年"] = "4年";
	}

       }

    }



  }

  header('Content-Type: application/json');
  //json形式で index.php へバックする
  echo json_encode($model_list);
 ?>
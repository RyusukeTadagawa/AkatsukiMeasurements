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

    $sql = $pdo->prepare ( 'SELECT tbcourse.CrsCode,tbcourse.CrsName FROM tbschoolcourse 
                            inner join tbcourse on tbschoolcourse.CrsCode = tbcourse.CrsCode WHERE tbschoolcourse.SchCode =? and tbschoolcourse.UpdSts<>? ' );

    $sql->execute([$school_id,'9']);

    $model_list = array();
    $model_list[""] = "選択して下さい";

    foreach ( $sql->fetchAll () as $row ) {
        $model_list[$row['CrsCode']] = $row['CrsName'];
    }
  }

  header('Content-Type: application/json');
  //json形式で index.php へバックする
  echo json_encode($model_list);
 ?>
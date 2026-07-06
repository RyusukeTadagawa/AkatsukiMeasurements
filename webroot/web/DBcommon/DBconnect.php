<?php
	/* DB接続 */
	try {
		$pdo = new PDO('mysql:host=localhost;port=3306;dbname=satohdp;charset=utf8','root', 'satoh5056');
	} catch ( PDOException $e ) {
	}
?>
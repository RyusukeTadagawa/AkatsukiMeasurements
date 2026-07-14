<?php
	/* DB接続 */
	try {
		$pdo = new PDO('mysql:host=localhost;port=3306;dbname=satohdp;charset=utf8','eccube', 'yasuo0117');
	} catch ( PDOException $e ) {
	}
?>
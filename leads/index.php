<?php
// Arquivo de proteção - bloqueia acesso direto à pasta
header('HTTP/1.0 403 Forbidden');
exit('Acesso negado');
?>
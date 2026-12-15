<?php
return ['driver'=>getenv('TIMO_DRIVER') ?: 'mysql','host'=>getenv('TIMO_DB_HOST') ?: '127.0.0.1','port'=>getenv('TIMO_DB_PORT') ?: '3306','database'=>getenv('TIMO_DB_NAME') ?: 'timoroute_db','user'=>getenv('TIMO_DB_USER') ?: 'root','password'=>getenv('TIMO_DB_PASSWORD') !== false ? getenv('TIMO_DB_PASSWORD') : ''];

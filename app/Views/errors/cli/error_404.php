<?php

use CodeIgniter\CLI\CLI;

CLI::error('ERROR: 404');
CLI::write($message ?? 'Page not found.');
CLI::newLine();

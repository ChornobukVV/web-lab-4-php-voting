<?php
$initialVotes = ['cpp' => 0, 'php' => 0, 'java' => 0];
$method = $_SERVER['REQUEST_METHOD'];
$choice = $_POST['language'] ?? null;

if ($method !== 'GET' && $method !== 'POST') {
    header('Allow: GET, POST');
    http_response_code(405);
    $error = 'Для цієї сторінки доступні лише методи GET і POST.';
} elseif ($method === 'POST' && (!is_string($choice) || !isset($initialVotes[$choice]))) {
    http_response_code(400);
    $error = 'Оберіть одну з мов програмування у формі голосування.';
} else {
    try {
        $file = fopen(__DIR__ . '/votes.txt', $method === 'POST' ? 'r+' : 'r');
        if ($file === false) {
            throw new RuntimeException('Cannot open votes.txt');
        }

        try {
            // POST locks the entire read/update/write operation.
            if (!flock($file, $method === 'POST' ? LOCK_EX : LOCK_SH)) {
                throw new RuntimeException('Cannot lock votes.txt');
            }

            $votes = json_decode(stream_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
            if (!is_array($votes) || array_diff_key($initialVotes, $votes) || array_diff_key($votes, $initialVotes)) {
                throw new RuntimeException('Invalid vote keys');
            }
            foreach ($votes as $count) {
                if (!is_int($count) || $count < 0) {
                    throw new RuntimeException('Invalid vote count');
                }
            }

            if ($method === 'POST') {
                $votes[$choice]++;
                $record = json_encode($votes, JSON_THROW_ON_ERROR) . PHP_EOL;
                if (!rewind($file) || fwrite($file, $record) !== strlen($record)
                    || !ftruncate($file, strlen($record)) || !fflush($file)) {
                    throw new RuntimeException('Cannot save votes.txt');
                }
            }
        } finally {
            fclose($file);
        }

        if ($method === 'POST') {
            header('Location: results.php', true, 303);
            exit;
        }
        $total = array_sum($votes);
    } catch (RuntimeException | JsonException $exception) {
        error_log($exception->getMessage());
        http_response_code(500);
        $error = 'Результати голосування тимчасово недоступні.';
    }
}

require __DIR__ . '/index.php';

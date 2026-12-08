<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Legacy\LogicManager\TestLogic;

define('_CONCEPTS', [
    __('tests.55-concept-1'),
    __('tests.55-concept-2'),
    __('tests.55-concept-3'),
    __('tests.55-concept-4'),
    __('tests.55-concept-5'),
    __('tests.55-concept-6'),
    __('tests.55-concept-7'),
    __('tests.55-concept-8'),
    __('tests.55-concept-9'),
    __('tests.55-concept-10'),
    __('tests.55-concept-11'),
    __('tests.55-concept-12'),
    __('tests.55-concept-13'),
    __('tests.55-concept-14'),
]);

$legacyTest = legacy_test();

$time_str = '';

$count = count(_CONCEPTS);

// fetch previous results
$results = DB::scalar('SELECT '.('result FROM results_others WHERE userID = ? AND testID = ?').' LIMIT 1', (array) ([watchedStudentId(), $legacyTest->id])) ?? false;

if ($results) {
    $results = explode(',', $results);
}

$time = ! empty($legacyTest->rawResults[0]) ? $legacyTest->rawResults[0] : 0;

$minutes = floor($time / 60);
$seconds = $time - $minutes * 60;

if ($minutes) {
    $time_str .= $minutes == 1 ? '1 minuto e ' : $minutes.' minuti e ';
}

$time_str .= $seconds == 1 ? '1 secondo' : $seconds.' secondi';

// process result
TestLogic::setParameterCount($count)
    ->setTestSubmitFunction(
        function ($count) {
            $rightN = 0;
            $legacyTest = legacy_test();
            $concepts = _CONCEPTS;
            $results = $_POST['field_other'];

            foreach ($results as &$value) {
                $value = str_replace(',', '', trim($value));
                $found = array_search(strtolower($value), $concepts);

                if ($found !== false) {
                    $rightN++;
                    $concepts[$found] = '-';
                }
            }

            $results = implode(',', $results);

            DB::delete('DELETE FROM '.('results_others WHERE userID = ? AND testID = ?'), (array) ([Auth::id(), $legacyTest->id]));
            DB::insert('INSERT INTO '.('results_others (userID, testID, result) VALUES (?, ?, ?)'), (array) ([Auth::id(), $legacyTest->id, $results]));

            return round($rightN / $count * 100);
        }
    );

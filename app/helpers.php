<?php

function translateField($field, $lang = '') {
    if (empty($lang)) {
        return json_decode($field)->{app()->getLocale()} ?? '';
    }

    return json_decode($field)->{$lang} ?? '';
}
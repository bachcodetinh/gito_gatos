<?php
/* 
filename: helper_function.php
author: le ba cao minh

created: December 6, 2026
last modified: December 6, 2026
description: php helper function file for the whole project

AI acknowledgement: Cao Minh use Claude and Gemini for:
                    - cross checking requirements with project descriptions.
                    - debugging
                    - program task planning
                    - technical solution search
                    - syntax and technical explain

----------------------------------------------------------------
                    Helper Functions
----------------------------------------------------------------*/
// Input cleaning functions
function clean_string(string $data): string
{
    if (!isset($_POST[$data]) || !is_string($_POST[$data])) {
        return '';
    }
    $a = trim($_POST[$data]);
    $b = stripslashes($a);
    return $b;
}

function clean_array(string $data): array
{
    if (!isset($_POST[$data]) || !is_array($_POST[$data])) {
        return [];
    }
    $clean_array = [];
    foreach ($_POST[$data] as $a) {
        if (is_string($a)) {
            $b = stripslashes($a);
            $c = trim($b);
            if ($c !== '') {
                $clean_array[] = $c;
            }
        }
    }
    return $clean_array;
}

// helper functions
function string_max_length(string $str, int $max): bool
{
    $length = mb_strlen($str, 'UTF-8');
    if ($length > $max) {
        return TRUE;
    };
    return FALSE;
}

// helper neutralize html function
function neutral_html(string $str): string
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
?>
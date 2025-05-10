<?php

namespace App\Helpers;

class BigInForms
{
    public static function generateFormInputs($form){
        $data = [];
        $html = new \DOMDocument();
        @$html->loadHTMLFile($form);
        $form = $html->getElementById('BiginWebToRecordForm5568285000002347041');
        foreach ($form->getElementsByTagName('input') as $input) {
            if (!$input->getAttribute('name'))
                continue;
            $data[$input->getAttribute('name')] = $input->getAttribute('value');
        }
        return $data;
    }

    public static function submitFormInputs($form, $data){
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $form);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_exec($ch);
        curl_close($ch);
    }
}
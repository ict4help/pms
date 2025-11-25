<?php

namespace Modules\Efactura\Services;

class EfacturaValidator
{
    /**
     * Validates an XML file against UBL 2.1 + CIUS-RO XSD
     *
     * @param string $xmlContent
     * @param string $xsdPath
     * @return array
     */
    public function validate(string $xmlContent, string $xsdPath): array
    {
        $errors = [];
        libxml_use_internal_errors(true);

        $dom = new \DOMDocument();
        $dom->loadXML($xmlContent);

        if (!$dom->schemaValidate($xsdPath)) {
            $errors = $this->libxmlErrorsToArray(libxml_get_errors());
        }

        libxml_clear_errors();
        libxml_use_internal_errors(false);

        return $errors;
    }

    private function libxmlErrorsToArray(array $libxmlErrors): array
    {
        $messages = [];
        foreach ($libxmlErrors as $error) {
            $messages[] = trim($error->message) . " at line " . $error->line;
        }
        return $messages;
    }
}

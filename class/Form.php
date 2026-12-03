<?php
/**
 * Class Form
 * Pustaka pembangun elemen form HTML dinamis dengan escaping dan nilai default.
 */
class Form
{
    private $fields = [];
    private $hiddenFields = [];
    private $action;
    private $submit;
    private $enctype;

    public function __construct($action = "", $submit = "Submit Form", $enctype = "")
    {
        $this->action  = $action;
        $this->submit  = $submit;
        $this->enctype = $enctype;
    }

    /**
     * Menambahkan field input ke dalam form.
     *
     * @param string       $name       Nama atribut field
     * @param string       $label      Label tampilan field
     * @param string       $type       Tipe input (text, textarea, select, radio, checkbox, password, date, number, file)
     * @param array        $options    Opsi untuk select, radio, atau checkbox
     * @param string|array $default    Nilai default atau nilai input ulang saat validasi gagal
     * @param bool         $required   Menentukan apakah atribut HTML required ditambahkan
     * @param array        $attributes Atribut HTML tambahan (placeholder, min, step, accept, dll.)
     */
    public function addField($name, $label, $type = "text", $options = [], $default = "", $required = false, $attributes = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "number", "file"];
        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        $this->fields[] = [
            "name"       => $name,
            "label"      => $label,
            "type"       => $type,
            "options"    => $options,
            "default"    => $default,
            "required"   => (bool) $required,
            "attributes" => is_array($attributes) ? $attributes : []
        ];
    }

    /**
     * Menambahkan input tersembunyi (hidden) ke dalam form.
     */
    public function addHidden($name, $value)
    {
        $this->hiddenFields[] = [
            "name"  => $name,
            "value" => $value
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
    }

    private function renderAttributes($attributes)
    {
        $html = "";
        foreach ($attributes as $attr => $val) {
            if (is_bool($val)) {
                if ($val) {
                    $html .= " " . $this->e($attr);
                }
                continue;
            }
            $html .= " " . $this->e($attr) . '="' . $this->e($val) . '"';
        }
        return $html;
    }

    public function displayForm()
    {
        $enctypeAttr = $this->enctype !== "" ? ' enctype="' . $this->e($this->enctype) . '"' : "";
        echo '<form action="' . $this->e($this->action) . '" method="POST"' . $enctypeAttr . ' class="oop-form">';

        foreach ($this->hiddenFields as $hidden) {
            echo '<input type="hidden" name="' . $this->e($hidden["name"]) . '" value="' . $this->e($hidden["value"]) . '">';
        }

        echo '<table class="form-table">';

        foreach ($this->fields as $field) {
            $name     = $this->e($field["name"]);
            $reqAttr  = $field["required"] ? " required" : "";
            $reqMark  = $field["required"] ? ' <span class="required-mark">*</span>' : "";
            $extra    = $this->renderAttributes($field["attributes"]);
            $default  = $field["default"];

            echo '<tr>';
            echo '<td class="form-label-cell"><label for="field_' . $name . '">' . $this->e($field["label"]) . $reqMark . '</label></td>';
            echo '<td class="form-input-cell">';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea id="field_' . $name . '" name="' . $name . '" rows="4"' . $reqAttr . $extra . '>'
                        . $this->e(is_array($default) ? "" : $default) . '</textarea>';
                    break;

                case "select":
                    echo '<select id="field_' . $name . '" name="' . $name . '"' . $reqAttr . $extra . '>';
                    foreach ($field["options"] as $v => $label) {
                        $selected = ((string) $default === (string) $v) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $selected . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    echo '<div class="option-group">';
                    $first = true;
                    foreach ($field["options"] as $v => $label) {
                        $checked = ((string) $default === (string) $v) ? " checked" : "";
                        $radioReq = ($first && $field["required"]) ? " required" : "";
                        echo '<label class="option-item"><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"' . $checked . $radioReq . '> '
                            . $this->e($label) . '</label> ';
                        $first = false;
                    }
                    echo '</div>';
                    break;

                case "checkbox":
                    $selectedValues = is_array($default)
                        ? array_map("strval", $default)
                        : ($default !== "" ? [(string) $default] : []);
                    echo '<div class="option-group">';
                    foreach ($field["options"] as $v => $label) {
                        $checked = in_array((string) $v, $selectedValues, true) ? " checked" : "";
                        echo '<label class="option-item"><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"' . $checked . '> '
                            . $this->e($label) . '</label> ';
                    }
                    echo '</div>';
                    break;

                case "password":
                    echo '<input id="field_' . $name . '" type="password" name="' . $name . '"' . $reqAttr . $extra . '>';
                    break;

                case "date":
                    echo '<input id="field_' . $name . '" type="date" name="' . $name . '" value="'
                        . $this->e(is_array($default) ? "" : $default) . '"' . $reqAttr . $extra . '>';
                    break;

                case "number":
                    echo '<input id="field_' . $name . '" type="number" name="' . $name . '" value="'
                        . $this->e(is_array($default) ? "" : $default) . '"' . $reqAttr . $extra . '>';
                    break;

                case "file":
                    echo '<input id="field_' . $name . '" type="file" name="' . $name . '"' . $reqAttr . $extra . '>';
                    break;

                default:
                    echo '<input id="field_' . $name . '" type="text" name="' . $name . '" value="'
                        . $this->e(is_array($default) ? "" : $default) . '"' . $reqAttr . $extra . '>';
            }

            echo '</td></tr>';
        }

        echo '<tr><td colspan="2" class="form-submit-cell"><button type="submit" class="btn btn-primary">'
            . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}

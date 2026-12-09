<?php
declare(strict_types=1);

class Form
{
    private array $fields = [];
    private string $action;
    private string $submit;
    private string $enctype = 'application/x-www-form-urlencoded';

    public function __construct(string $action = '', string $submit = 'Submit Form')
    { $this->action = $action; $this->submit = $submit; }

    public function addField(string $name, string $label, string $type = 'text', array $options = [], array $attributes = []): void
    {
        $allowed = ['text', 'textarea', 'select', 'radio', 'checkbox', 'password', 'date', 'email', 'number', 'file', 'hidden'];
        if (!in_array($type, $allowed, true)) $type = 'text';
        $this->fields[] = ['name'=>$name, 'label'=>$label, 'type'=>$type, 'options'=>$options, 'attributes'=>$attributes];
    }

    public function setEnctype(string $enctype): void
    {
        $allowed = ['application/x-www-form-urlencoded', 'multipart/form-data'];
        if (in_array($enctype, $allowed, true)) $this->enctype = $enctype;
    }

    private function e(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }

    public function displayForm(array $values = []): void
    {
        echo '<form action="'.$this->e($this->action).'" method="POST" enctype="'.$this->e($this->enctype).'"><table class="form-table">';
        foreach ($this->fields as $field) {
            $name=$this->e($field['name']); $type=$field['type']; $attrs=$field['attributes'];
            $required=!empty($attrs['required']) ? ' required' : '';
            $default=$values[$field['name']] ?? ($attrs['default'] ?? '');
            echo '<tr><td><label for="'.$name.'">'.$this->e($field['label']).'</label></td><td>';
            if ($type === 'hidden') {
                echo '<input type="hidden" name="'.$name.'" value="'.$this->e($default).'">';
            } elseif ($type === 'file') {
                echo '<input id="'.$name.'" type="file" name="'.$name.'"'.(isset($attrs['accept']) ? ' accept="'.$this->e($attrs['accept']).'"' : '').$required.'>';
            } elseif ($type === 'textarea') {
                echo '<textarea id="'.$name.'" name="'.$name.'" rows="4"'.$required.'>'.$this->e($default).'</textarea>';
            } elseif ($type === 'select') {
                echo '<select id="'.$name.'" name="'.$name.'"'.$required.'>';
                foreach ($field['options'] as $v=>$label) echo '<option value="'.$this->e($v).'"'.((string)$default===(string)$v?' selected':'').'>'.$this->e($label).'</option>';
                echo '</select>';
            } elseif ($type === 'radio' || $type === 'checkbox') {
                foreach ($field['options'] as $v=>$label) {
                    $inputName=$type==='checkbox' ? $name.'[]' : $name;
                    $checked=$type==='checkbox' ? (is_array($default)&&in_array((string)$v,array_map('strval',$default),true)) : ((string)$default===(string)$v);
                    echo '<label class="choice"><input type="'.$type.'" name="'.$inputName.'" value="'.$this->e($v).'"'.($checked?' checked':'').$required.'> '.$this->e($label).'</label> ';
                }
            } else {
                $htmlType=$type==='email'?'email':($type==='number'?'number':$type);
                echo '<input id="'.$name.'" type="'.$htmlType.'" name="'.$name.'" value="'.$this->e($default).'"'.(isset($attrs['min']) ? ' min="'.$this->e($attrs['min']).'"' : '').(isset($attrs['step']) ? ' step="'.$this->e($attrs['step']).'"' : '').$required.'>';
            }
            echo '</td></tr>';
        }
        echo '<tr><td colspan="2"><button type="submit">'.$this->e($this->submit).'</button></td></tr></table></form>';
    }
}

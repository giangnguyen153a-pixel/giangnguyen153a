<?php

class __Mustache_b7635ec086d9401a3dd51a2755dee35f extends \Mustache\Template
{
    private $lambdaHelper;
    protected $strictCallables = true;

    public function renderInternal(\Mustache\Context $context, $indent = '')
    {
        $this->lambdaHelper = new \Mustache\LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '<div class="fp-login-form">
';
        $buffer .= $indent . '    <div class="fp-content-center">
';
        $buffer .= $indent . '        <form class="form">
';
        $buffer .= $indent . '            <div class="fp-formset">
';
        $buffer .= $indent . '                <div class="fp-login-popup mb-3">
';
        $buffer .= $indent . '                    <div class="fp-popup">
';
        $buffer .= $indent . '                        <p class="mdl-align">
';
        $buffer .= $indent . '                            <button class="fp-login-popup-but btn-primary btn">';
        $value = $context->find('str');
        $buffer .= $this->section158a68299938d1165f3c2046ed2b5240($context, $indent, $value);
        $buffer .= '</button>
';
        $buffer .= $indent . '                        </p>
';
        $buffer .= $indent . '                    </div>
';
        $buffer .= $indent . '                </div>
';
        $buffer .= $indent . '                <div class="fp-login-textarea mb-3">
';
        $buffer .= $indent . '                    <textarea class="form-control"></textarea>
';
        $buffer .= $indent . '                </div>
';
        $buffer .= $indent . '                <div class="fp-login-select mb-3">
';
        $buffer .= $indent . '                    <label class="form-control-label"></label>
';
        $buffer .= $indent . '                    <select class="form-select"></select>
';
        $buffer .= $indent . '                </div>
';
        $buffer .= $indent . '                <div class="fp-login-input mb-3">
';
        $buffer .= $indent . '                    <label class="form-control-label"></label>
';
        $buffer .= $indent . '                    <input class="form-control"/>
';
        $buffer .= $indent . '                </div>
';
        $buffer .= $indent . '                <div class="fp-login-radiogroup mb-3">
';
        $buffer .= $indent . '                    <label class="form-control-label"></label>
';
        $buffer .= $indent . '                    <div class="fp-login-radio"><input class="form-control" /> <label></label></div>
';
        $buffer .= $indent . '                </div>
';
        $buffer .= $indent . '                <div class="fp-login-checkbox mb-3 d-flex flex-wrap gap-1 align-items-center">
';
        $buffer .= $indent . '                    <label class="form-control-label"></label>
';
        $buffer .= $indent . '                    <input class="form-check-input"/>
';
        $buffer .= $indent . '                </div>
';
        $buffer .= $indent . '            </div>
';
        $buffer .= $indent . '            <p class="mdl-align"><button class="fp-login-submit btn-primary btn">';
        $value = $context->find('str');
        $buffer .= $this->section834c00e4edc4b3f962d6edbae0f28e61($context, $indent, $value);
        $buffer .= '</button></p>
';
        $buffer .= $indent . '        </form>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '</div>
';

        return $buffer;
    }

    private function section158a68299938d1165f3c2046ed2b5240(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = 'login, repository';
            $value = call_user_func($value, $source, $this->lambdaHelper);
    
            if ($value instanceof \Mustache\RenderedString) {
                return $value->getValue();
            }
    
            if (is_string($value)) {
                if (strpos($value, '{{') === false) {
                    return $value;
                }
    
                return $this->mustache
                    ->loadLambda($value)
                    ->renderInternal($context);
            }
        }
    
        if (!empty($value)) {
            $values = $this->isIterable($value) ? $value : [$value];
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'login, repository';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section834c00e4edc4b3f962d6edbae0f28e61(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = 'submit, repository';
            $value = call_user_func($value, $source, $this->lambdaHelper);
    
            if ($value instanceof \Mustache\RenderedString) {
                return $value->getValue();
            }
    
            if (is_string($value)) {
                if (strpos($value, '{{') === false) {
                    return $value;
                }
    
                return $this->mustache
                    ->loadLambda($value)
                    ->renderInternal($context);
            }
        }
    
        if (!empty($value)) {
            $values = $this->isIterable($value) ? $value : [$value];
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'submit, repository';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}

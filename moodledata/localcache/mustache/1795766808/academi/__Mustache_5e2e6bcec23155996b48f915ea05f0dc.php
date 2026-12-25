<?php

class __Mustache_5e2e6bcec23155996b48f915ea05f0dc extends \Mustache\Template
{
    private $lambdaHelper;
    protected $strictCallables = true;

    public function renderInternal(\Mustache\Context $context, $indent = '')
    {
        $this->lambdaHelper = new \Mustache\LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '<div class="form-item row" id="admin-mobilecssurl">
';
        $buffer .= $indent . '    <div class="form-label col-sm-3 text-sm-end">
';
        $buffer .= $indent . '        <div>
';
        $buffer .= $indent . '            ';
        $value = $context->find('str');
        $buffer .= $this->sectionF2d3120b3e38f98b86825410d9af6dfe($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '    <div class="form-setting col-sm-9">
';
        $buffer .= $indent . '        <div class="form-text mt-2">
';
        $buffer .= $indent . '            <div class="row g-4">
';
        $buffer .= $indent . '                <div class="col-12 col-lg-8 col-xl-6 text-center mb-3">
';
        $buffer .= $indent . '                    <div class="tool-mobile-branding-preview-wrapper">
';
        $buffer .= $indent . '                        <div class="rounded overflow-hidden border">
';
        if ($partial = $this->mustache->loadPartial('tool_mobile/feature_animation_custom')) {
            $buffer .= $partial->renderInternal($context, $indent . '                            ');
        }
        $buffer .= $indent . '                        </div>
';
        $buffer .= $indent . '
';
        $value = $context->find('learnmore');
        $buffer .= $this->sectionC564c3b08ec3de207f372c2154658a2b($context, $indent, $value);
        $value = $context->find('learnmore');
        if (empty($value)) {
            
            $buffer .= $indent . '                        <div class="mt-1 small">
';
            $buffer .= $indent . '                            <a href="';
            $value = $this->resolveValue($context->find('link'), $context);
            $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
            $buffer .= '" rel="noopener noreferrer" target="_blank"
';
            $buffer .= $indent . '                                aria-label="';
            $value = $context->find('str');
            $buffer .= $this->sectionF7cdb8c39aabd140770e3ba4fdb5a0bc($context, $indent, $value);
            $buffer .= ' (';
            $value = $context->find('str');
            $buffer .= $this->section7d132991ea5ac63e1ca9f2b1fb1646e2($context, $indent, $value);
            $buffer .= ')">
';
            $buffer .= $indent . '                                ';
            $value = $context->find('str');
            $buffer .= $this->sectionF7cdb8c39aabd140770e3ba4fdb5a0bc($context, $indent, $value);
            $buffer .= '
';
            $buffer .= $indent . '                                <i class="fa fa-external-link ps-1" role="img" aria-label="';
            $value = $context->find('str');
            $buffer .= $this->section7d132991ea5ac63e1ca9f2b1fb1646e2($context, $indent, $value);
            $buffer .= '"
';
            $buffer .= $indent . '                                    title="';
            $value = $context->find('str');
            $buffer .= $this->section7d132991ea5ac63e1ca9f2b1fb1646e2($context, $indent, $value);
            $buffer .= '">
';
            $buffer .= $indent . '                                </i>
';
            $buffer .= $indent . '                            </a>
';
            $buffer .= $indent . '                        </div>
';
        }
        $buffer .= $indent . '                    </div>
';
        $buffer .= $indent . '                </div>
';
        $buffer .= $indent . '            </div>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '</div>
';
        $buffer .= $indent . '
';

        return $buffer;
    }

    private function sectionF2d3120b3e38f98b86825410d9af6dfe(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = ' brandingandcustomisation, tool_mobile ';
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
                
                $buffer .= ' brandingandcustomisation, tool_mobile ';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section3738e09c1afa8b6473cb95b3290e0215(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = ' brandingbrandcoloursacrosstheapp, tool_mobile ';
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
                
                $buffer .= ' brandingbrandcoloursacrosstheapp, tool_mobile ';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section849e40d5b663e0bb9daa8260ee07e467(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = ' brandingbrandcoloursacrosstheapplearnmore, tool_mobile ';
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
                
                $buffer .= ' brandingbrandcoloursacrosstheapplearnmore, tool_mobile ';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE3512383dce3005a12715a9f1bd5361c(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = ' learnmore, tool_mobile ';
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
                
                $buffer .= ' learnmore, tool_mobile ';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionC564c3b08ec3de207f372c2154658a2b(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = '
                        <div class="mt-1 small text-muted">
                            {{#str}} brandingbrandcoloursacrosstheapp, tool_mobile {{/str}}
                            <a href="{{link}}" rel="noopener noreferrer"
                                aria-label="{{#str}} brandingbrandcoloursacrosstheapplearnmore, tool_mobile {{/str}}">
                                {{#str}} learnmore, tool_mobile {{/str}}
                            </a>
                        </div>
                        ';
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
                
                $buffer .= $indent . '                        <div class="mt-1 small text-muted">
';
                $buffer .= $indent . '                            ';
                $value = $context->find('str');
                $buffer .= $this->section3738e09c1afa8b6473cb95b3290e0215($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '                            <a href="';
                $value = $this->resolveValue($context->find('link'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '" rel="noopener noreferrer"
';
                $buffer .= $indent . '                                aria-label="';
                $value = $context->find('str');
                $buffer .= $this->section849e40d5b663e0bb9daa8260ee07e467($context, $indent, $value);
                $buffer .= '">
';
                $buffer .= $indent . '                                ';
                $value = $context->find('str');
                $buffer .= $this->sectionE3512383dce3005a12715a9f1bd5361c($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '                            </a>
';
                $buffer .= $indent . '                        </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionF7cdb8c39aabd140770e3ba4fdb5a0bc(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = ' brandinginappsportal, tool_mobile ';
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
                
                $buffer .= ' brandinginappsportal, tool_mobile ';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section7d132991ea5ac63e1ca9f2b1fb1646e2(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = ' opensinnewwindow, core ';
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
                
                $buffer .= ' opensinnewwindow, core ';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}

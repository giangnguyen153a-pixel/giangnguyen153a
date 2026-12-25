<?php

class __Mustache_d2ae6aee6db2d207390d653a12d8aeb3 extends \Mustache\Template
{
    private $lambdaHelper;
    protected $strictCallables = true;

    public function renderInternal(\Mustache\Context $context, $indent = '')
    {
        $this->lambdaHelper = new \Mustache\LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '
';
        $buffer .= $indent . '<div class="block-myoverview block-cards" data-region="myoverview">
';
        $buffer .= $indent . '    <div class="container-fluid p-0">
';
        $buffer .= $indent . '        <div class="text-xs-center text-center mt-3" data-region="empty-message">
';
        $buffer .= $indent . '            <img class="empty-placeholder-image-lg mt-1"
';
        $buffer .= $indent . '                    src="';
        $value = $this->resolveValue($context->find('nocoursesimg'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '"
';
        $buffer .= $indent . '                    alt=""
';
        $buffer .= $indent . '            >
';
        $buffer .= $indent . '            <h4 class="h4 mt-3 mb-0">';
        $value = $this->resolveValue($context->find('title'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '</h4>
';
        $buffer .= $indent . '            <p class="mt-3 mb-0">';
        $value = $this->resolveValue($context->find('intro'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '</p>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '            <div class="mt-5 mb-0 whitebutton" id="action_bar">
';
        $value = $context->find('buttons');
        $buffer .= $this->section852013df32481efe9ecb4378d45678d0($context, $indent, $value);
        $buffer .= $indent . '            </div>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '</div>
';

        return $buffer;
    }

    private function section852013df32481efe9ecb4378d45678d0(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = '
                    {{>core/single_button}}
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
                
                if ($partial = $this->mustache->loadPartial('core/single_button')) {
                    $buffer .= $partial->renderInternal($context, $indent . '                    ');
                }
                $context->pop();
            }
        }
    
        return $buffer;
    }

}

<?php

class __Mustache_cc3e82ecbdfe0c7d8c406390220cc638 extends \Mustache\Template
{
    private $lambdaHelper;
    protected $strictCallables = true;

    public function renderInternal(\Mustache\Context $context, $indent = '')
    {
        $this->lambdaHelper = new \Mustache\LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '<div class="theme-boost-union-settingoverridenotification">
';
        $buffer .= $indent . '    <div class="row g-2 align-items-start">
';
        $buffer .= $indent . '        <div class="col-12 col-md pe-3">
';
        $buffer .= $indent . '            <strong>';
        $value = $context->find('str');
        $buffer .= $this->sectionFf2dd29c6b15f65b9d4ec005e1db840e($context, $indent, $value);
        $buffer .= '</strong><br />
';
        $buffer .= $indent . '            ';
        $value = $this->resolveValue($context->find('message'), $context);
        $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
        $buffer .= '
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '        <div class="col-12 col-md-auto settingoverride-actions text-start text-md-end">
';
        $buffer .= $indent . '            ';
        $value = $this->resolveValue($context->find('actionshtml'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '</div>
';

        return $buffer;
    }

    private function sectionFf2dd29c6b15f65b9d4ec005e1db840e(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = 'settingoverridenotificationtitle, theme_boost_union';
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
                
                $buffer .= 'settingoverridenotificationtitle, theme_boost_union';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}

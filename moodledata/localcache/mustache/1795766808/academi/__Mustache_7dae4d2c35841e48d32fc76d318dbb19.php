<?php

class __Mustache_7dae4d2c35841e48d32fc76d318dbb19 extends \Mustache\Template
{
    private $lambdaHelper;
    protected $strictCallables = true;

    public function renderInternal(\Mustache\Context $context, $indent = '')
    {
        $this->lambdaHelper = new \Mustache\LambdaHelper($this->mustache, $context);
        $buffer = '';

        if ($parent = $this->mustache->loadPartial('core/notification_base')) {
            $context->pushBlockContext([
                'alertclass' => [$this, 'block68b4d9f1b5bacc23245e13158c6e456c'],
            ]);
            $buffer .= $parent->renderInternal($context, $indent);
            $context->popBlockContext();
        }

        return $buffer;
    }


    public function block68b4d9f1b5bacc23245e13158c6e456c($context)
    {
        $indent = $buffer = '';
        $buffer .= $indent . 'alert-success';
    
        return $buffer;
    }
}

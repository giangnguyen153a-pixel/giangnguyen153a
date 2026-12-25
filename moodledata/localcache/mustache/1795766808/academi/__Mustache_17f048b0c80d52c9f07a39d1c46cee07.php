<?php

class __Mustache_17f048b0c80d52c9f07a39d1c46cee07 extends \Mustache\Template
{
    private $lambdaHelper;
    protected $strictCallables = true;

    public function renderInternal(\Mustache\Context $context, $indent = '')
    {
        $this->lambdaHelper = new \Mustache\LambdaHelper($this->mustache, $context);
        $buffer = '';

        if ($parent = $this->mustache->loadPartial('core/notification_base')) {
            $context->pushBlockContext([
                'alertclass' => [$this, 'block28846b5b98ccf00daa31c59d5af21e4e'],
            ]);
            $buffer .= $parent->renderInternal($context, $indent);
            $context->popBlockContext();
        }

        return $buffer;
    }


    public function block28846b5b98ccf00daa31c59d5af21e4e($context)
    {
        $indent = $buffer = '';
        $buffer .= $indent . 'alert-warning';
    
        return $buffer;
    }
}

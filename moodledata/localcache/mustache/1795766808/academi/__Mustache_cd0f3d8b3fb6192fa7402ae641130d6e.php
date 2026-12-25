<?php

class __Mustache_cd0f3d8b3fb6192fa7402ae641130d6e extends \Mustache\Template
{
    private $lambdaHelper;
    protected $strictCallables = true;

    public function renderInternal(\Mustache\Context $context, $indent = '')
    {
        $this->lambdaHelper = new \Mustache\LambdaHelper($this->mustache, $context);
        $buffer = '';

        if ($parent = $this->mustache->loadPartial('core/notification_base')) {
            $context->pushBlockContext([
                'alertclass' => [$this, 'blockD60644d571e50184b24a248777c976cf'],
            ]);
            $buffer .= $parent->renderInternal($context, $indent);
            $context->popBlockContext();
        }

        return $buffer;
    }


    public function blockD60644d571e50184b24a248777c976cf($context)
    {
        $indent = $buffer = '';
        $buffer .= $indent . 'alert-info';
    
        return $buffer;
    }
}

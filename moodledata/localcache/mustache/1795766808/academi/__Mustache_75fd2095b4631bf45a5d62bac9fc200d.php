<?php

class __Mustache_75fd2095b4631bf45a5d62bac9fc200d extends \Mustache\Template
{
    private $lambdaHelper;
    protected $strictCallables = true;

    public function renderInternal(\Mustache\Context $context, $indent = '')
    {
        $this->lambdaHelper = new \Mustache\LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '<div class="theme-boost-union-settingdarkmodenotification">
';
        $buffer .= $indent . '    <div class="row g-2 align-items-start">
';
        $value = $context->find('darkmodeenabled');
        $buffer .= $this->sectionB2e24cdef87644f26983a64e15606379($context, $indent, $value);
        $value = $context->find('darkmodeenabled');
        if (empty($value)) {
            
            $buffer .= $indent . '        <div class="col-12 col-md pe-3">
';
            $buffer .= $indent . '            <strong>';
            $value = $context->find('str');
            $buffer .= $this->section2e00da5a5002e0a5ecd209dbdcbc33d7($context, $indent, $value);
            $buffer .= '</strong><br />
';
            $buffer .= $indent . '            ';
            $value = $context->find('str');
            $buffer .= $this->section321779c33ef3a150d3d505c6f735d22f($context, $indent, $value);
            $buffer .= '
';
            $buffer .= $indent . '        </div>
';
            $buffer .= $indent . '        <div class="col-12 col-md-auto settingdarkmode-actions text-start text-md-end">
';
            $buffer .= $indent . '            <span class="settings-actions">
';
            $buffer .= $indent . '                <a href="';
            $value = $this->resolveValue($context->findDot('config.wwwroot', true), $context);
            $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
            $buffer .= '/admin/settings.php?section=themesettingboost#theme_boost_experimental"
';
            $buffer .= $indent . '                   class="action-darkmode py-0 ms-0 me-0 pe-0"
';
            $buffer .= $indent . '                   title="';
            $value = $context->find('str');
            $buffer .= $this->section58403b931ed19da6874cef60fd42c085($context, $indent, $value);
            $buffer .= '"
';
            $buffer .= $indent . '                   aria-label="';
            $value = $context->find('str');
            $buffer .= $this->section58403b931ed19da6874cef60fd42c085($context, $indent, $value);
            $buffer .= '"
';
            $buffer .= $indent . '                   role="button">';
            $value = $context->find('pix');
            $buffer .= $this->section41213140f27366e66fb6e47548538896($context, $indent, $value);
            $buffer .= '</a>
';
            $buffer .= $indent . '            </span>
';
            $buffer .= $indent . '        </div>
';
        }
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '</div>
';

        return $buffer;
    }

    private function section3a5b7808b486a874e71e196a4d438ff0(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = 'settingdarkmodenotificationtitle, theme_boost_union';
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
                
                $buffer .= 'settingdarkmodenotificationtitle, theme_boost_union';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionB2e24cdef87644f26983a64e15606379(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = '
        <div class="col-12 col-md pe-3">
            <strong>{{#str}}settingdarkmodenotificationtitle, theme_boost_union{{/str}}</strong><br />
            {{message}}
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
                
                $buffer .= $indent . '        <div class="col-12 col-md pe-3">
';
                $buffer .= $indent . '            <strong>';
                $value = $context->find('str');
                $buffer .= $this->section3a5b7808b486a874e71e196a4d438ff0($context, $indent, $value);
                $buffer .= '</strong><br />
';
                $buffer .= $indent . '            ';
                $value = $this->resolveValue($context->find('message'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '
';
                $buffer .= $indent . '        </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section2e00da5a5002e0a5ecd209dbdcbc33d7(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = 'settingdarkmodenotificationtitlepossible, theme_boost_union';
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
                
                $buffer .= 'settingdarkmodenotificationtitlepossible, theme_boost_union';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section321779c33ef3a150d3d505c6f735d22f(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = 'settingdarkmodenotificationdisabled, theme_boost_union';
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
                
                $buffer .= 'settingdarkmodenotificationdisabled, theme_boost_union';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section58403b931ed19da6874cef60fd42c085(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = 'settingdarkmodenotificationactionsettings, theme_boost_union';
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
                
                $buffer .= 'settingdarkmodenotificationactionsettings, theme_boost_union';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section41213140f27366e66fb6e47548538896(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = 'i/settings, core, {{#str}}settingdarkmodenotificationactionsettings, theme_boost_union{{/str}}';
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
                
                $buffer .= 'i/settings, core, ';
                $value = $context->find('str');
                $buffer .= $this->section58403b931ed19da6874cef60fd42c085($context, $indent, $value);
                $context->pop();
            }
        }
    
        return $buffer;
    }

}

<?php

class __Mustache_4aa150a4151b03b9e19db7ca60fa9e22 extends \Mustache\Template
{
    private $lambdaHelper;
    protected $strictCallables = true;

    public function renderInternal(\Mustache\Context $context, $indent = '')
    {
        $this->lambdaHelper = new \Mustache\LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '<form action="';
        $value = $this->resolveValue($context->find('legacyseturl'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '" method="post" class="d-flex align-items-center editmode-switch-form ms-2">
';
        $value = $context->find('reactprops');
        $buffer .= $this->section695ca379926f7909eb49a831a89e0706($context, $indent, $value);
        $buffer .= $indent . '    <input type="hidden" name="sesskey" value="';
        $value = $this->resolveValue($context->find('sesskey'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '">
';
        $buffer .= $indent . '    <input type="hidden" name="pageurl" value="';
        $value = $this->resolveValue($context->find('pageurl'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '">
';
        $buffer .= $indent . '    <input type="hidden" name="context" value="';
        $value = $this->resolveValue($context->find('pagecontextid'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '">
';
        $buffer .= $indent . '    <noscript>
';
        $buffer .= $indent . '        <input type="submit" value="';
        $value = $context->find('str');
        $buffer .= $this->section784055b0413ba2959bcc3ebc23efe456($context, $indent, $value);
        $buffer .= '">
';
        $buffer .= $indent . '    </noscript>
';
        $buffer .= $indent . '</form>
';
        $value = $context->find('js');
        $buffer .= $this->sectionA1718c3cd0334d63dedcd473f5d357c8($context, $indent, $value);

        return $buffer;
    }

    private function sectionEea843e563e389d3cfdb11bcb4153159(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = '{{!
                }} checked{{!
            }}';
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
                
                $buffer .= ' checked';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section8eb26301b7adb5b471f5b42058e0700c(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = ' editmode ';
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
                
                $buffer .= ' editmode ';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionE1f50bcdac0a9d6c7d69ce2cbef449ed(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = '
    {
        "component": "@moodle/lms/core/EditModeSwitch",
        "class": "d-flex align-items-center",
        "props": {{{reactprops}}}
    }
    <div class="mds-switch mds-switch--variant-enable mds-switch--label-start">
        <input type="checkbox"{{!
            }} role="switch"{{!
            }} name="setmode"{{!
            }}{{#checked}}{{!
                }} checked{{!
            }}{{/checked}}{{!
            }} class="mds-switch-input"{{!
            }} id="{{elementid}}"{{!
            }} data-context="{{{pagecontextid}}}"{{!
            }} data-pageurl="{{{pageurl}}}"{{!
        }}>
        <label class="mds-switch-control" for="{{elementid}}">
            <span class="mds-switch-indicator" aria-hidden="true">
                <span class="mds-switch-focus-ring">
                    <span class="mds-switch-track">
                        <span class="mds-switch-thumb">
                            <span class="mds-switch-icon">
                                <span class="mds-switch-icon-item mds-switch-icon-item--unchecked"></span>
                                <span class="mds-switch-icon-item mds-switch-icon-item--checked"></span>
                            </span>
                        </span>
                    </span>
                </span>
            </span>
            <span class="mds-switch-label">{{#str}} editmode {{/str}}</span>
        </label>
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
                
                $buffer .= $indent . '    {
';
                $buffer .= $indent . '        "component": "@moodle/lms/core/EditModeSwitch",
';
                $buffer .= $indent . '        "class": "d-flex align-items-center",
';
                $buffer .= $indent . '        "props": ';
                $value = $this->resolveValue($context->find('reactprops'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '
';
                $buffer .= $indent . '    }
';
                $buffer .= $indent . '    <div class="mds-switch mds-switch--variant-enable mds-switch--label-start">
';
                $buffer .= $indent . '        <input type="checkbox"';
                $buffer .= ' role="switch"';
                $buffer .= ' name="setmode"';
                $value = $context->find('checked');
                $buffer .= $this->sectionEea843e563e389d3cfdb11bcb4153159($context, $indent, $value);
                $buffer .= ' class="mds-switch-input"';
                $buffer .= ' id="';
                $value = $this->resolveValue($context->find('elementid'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '"';
                $buffer .= ' data-context="';
                $value = $this->resolveValue($context->find('pagecontextid'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '"';
                $buffer .= ' data-pageurl="';
                $value = $this->resolveValue($context->find('pageurl'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '"';
                $buffer .= '>
';
                $buffer .= $indent . '        <label class="mds-switch-control" for="';
                $value = $this->resolveValue($context->find('elementid'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '">
';
                $buffer .= $indent . '            <span class="mds-switch-indicator" aria-hidden="true">
';
                $buffer .= $indent . '                <span class="mds-switch-focus-ring">
';
                $buffer .= $indent . '                    <span class="mds-switch-track">
';
                $buffer .= $indent . '                        <span class="mds-switch-thumb">
';
                $buffer .= $indent . '                            <span class="mds-switch-icon">
';
                $buffer .= $indent . '                                <span class="mds-switch-icon-item mds-switch-icon-item--unchecked"></span>
';
                $buffer .= $indent . '                                <span class="mds-switch-icon-item mds-switch-icon-item--checked"></span>
';
                $buffer .= $indent . '                            </span>
';
                $buffer .= $indent . '                        </span>
';
                $buffer .= $indent . '                    </span>
';
                $buffer .= $indent . '                </span>
';
                $buffer .= $indent . '            </span>
';
                $buffer .= $indent . '            <span class="mds-switch-label">';
                $value = $context->find('str');
                $buffer .= $this->section8eb26301b7adb5b471f5b42058e0700c($context, $indent, $value);
                $buffer .= '</span>
';
                $buffer .= $indent . '        </label>
';
                $buffer .= $indent . '    </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section695ca379926f7909eb49a831a89e0706(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = '
    {{#react}}
    {
        "component": "@moodle/lms/core/EditModeSwitch",
        "class": "d-flex align-items-center",
        "props": {{{reactprops}}}
    }
    <div class="mds-switch mds-switch--variant-enable mds-switch--label-start">
        <input type="checkbox"{{!
            }} role="switch"{{!
            }} name="setmode"{{!
            }}{{#checked}}{{!
                }} checked{{!
            }}{{/checked}}{{!
            }} class="mds-switch-input"{{!
            }} id="{{elementid}}"{{!
            }} data-context="{{{pagecontextid}}}"{{!
            }} data-pageurl="{{{pageurl}}}"{{!
        }}>
        <label class="mds-switch-control" for="{{elementid}}">
            <span class="mds-switch-indicator" aria-hidden="true">
                <span class="mds-switch-focus-ring">
                    <span class="mds-switch-track">
                        <span class="mds-switch-thumb">
                            <span class="mds-switch-icon">
                                <span class="mds-switch-icon-item mds-switch-icon-item--unchecked"></span>
                                <span class="mds-switch-icon-item mds-switch-icon-item--checked"></span>
                            </span>
                        </span>
                    </span>
                </span>
            </span>
            <span class="mds-switch-label">{{#str}} editmode {{/str}}</span>
        </label>
    </div>
    {{/react}}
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
                
                $value = $context->find('react');
                $buffer .= $this->sectionE1f50bcdac0a9d6c7d69ce2cbef449ed($context, $indent, $value);
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section784055b0413ba2959bcc3ebc23efe456(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = 'setmode, core';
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
                
                $buffer .= 'setmode, core';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionA1718c3cd0334d63dedcd473f5d357c8(\Mustache\Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (is_object($value) && is_callable($value)) {
            $source = '
require([\'core/edit_switch\'], function(editSwitch) {
    editSwitch.init(\'{{elementid}}\');
});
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
                
                $buffer .= $indent . 'require([\'core/edit_switch\'], function(editSwitch) {
';
                $buffer .= $indent . '    editSwitch.init(\'';
                $value = $this->resolveValue($context->find('elementid'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '\');
';
                $buffer .= $indent . '});
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}

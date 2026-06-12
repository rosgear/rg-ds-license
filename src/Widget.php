<?php
/**
 * Виджет информационной панели (Dashboard).
 * 
 * @link https://rosgear.ru/
 * @copyright Copyright (c) 2015 RosGear
 * @license https://rosgear.ru/license/
 */

namespace Rg\Dashboard\License;

use Ge;
use Ge\Helper\Html;
use Ge\Panel\Helper\Ext;

/**
 * Виджет информационной панели "Лицензия".
 * 
 * @author Anton Tivonenko <anton.tivonenko@gmail.com>
 * @package Rg\Dashboard\License
 * @since 1.0
 */
class Widget extends \Ge\Panel\Widget\DashboardWidget
{
    /**
     * {@inheritdoc}
     */
    public bool $useToolRefresh = false;

    /**
     * {@inheritdoc}
     */
    public bool $useToolSettings = false;

    /**
     * {@inheritdoc}
     */
    public array $css = [GE_DEBUG ? '/widget.css' : '/widget.min.css'];

    /**
     * {@inheritdoc}
     */
    protected string $id = 'rg.ds.license';

    /**
     * {@inheritdoc}
     */
    protected string $contentType = 'html';

    /**
     * {@inheritdoc}
     */
    public function init(): void
    {
        parent::init();

        $this->title = $this->t('License key');
        $this->color = 'yellow';
        $this->headerNoColor = true;
        $this->autoHeight = true;
        $this->cls = 'rg-widget-license';
    }

    /**
     * {@inheritdoc}
     */
    public function getContent(): string
    {
        /** @var \Ge\License\License $license */
        $license = Ge::$app->license;
        /** @var string|null Лицензионный ключ */
        $key = $license->getKey();
        $html = [];
        $html[] = Html::tag('h2', $this->t('Key: "{0}"', [$key ?: '0000-0000-000-000']), ['class' => 'rg-widget-license__key']);
        if (empty($key)) {
            $html[] = Html::tag('div', 
                $this->t('The key is not installed. You cannot fully use all the functionality of your web application components.'), 
                ['class' => 'rg-widget-license__msg-warning']
            );
            $html[] = Html::tag('div',
                Html::button(
                    $this->t('Activate'), 
                    ['onclick' => Ext::jsAppWidgetLoad('@backend/config/license')]
                ),
                ['style' => 'text-align:right']
            );
        } else {
            $html[] = Html::tag('div', 
                [
                    $this->t('The key has been activated') . ', ',
                    Html::a($this->t('read more'), '#', 
                        ['onclick' => Ext::jsAppWidgetLoad('@backend/config/license')]
                    ) . '.'
                ], 
                ['class' => 'rg-widget-license__msg']
            );
        }
        
        return Html::tags($html);
    }
}
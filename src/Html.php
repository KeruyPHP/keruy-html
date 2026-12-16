<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyHtml;

/**
 * If the first positional argument is a non-callable array, it sets attributes.
 * The remaining arguments are passed to HtmlElement::append().
 * Void tags accept Closure and callable array callbacks for configuration.
 *
 * # Root
 * @method static \KeruyPHP\KeruyHtml\Tags\TagHtml html(mixed ...$args)
 *
 * # Metadata
 * @method static \KeruyPHP\KeruyHtml\Tags\TagBase base(array|\Closure ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag head(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagLink link(array|\Closure ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagMeta meta(array|\Closure ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagStyle style(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag title(mixed ...$args)
 *
 * # Sections
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag address(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag article(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag aside(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag body(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagFooter footer(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag header(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag h1(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag h2(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag h3(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag h4(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag h5(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag h6(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag nav(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag section(mixed ...$args)
 *
 * # Grouping
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag blockquote(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag dd(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagDiv div(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag dl(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag dt(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag figcaption(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag figure(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag hr(array|\Closure ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagLi li(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagMain main(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagOl ol(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag p(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag pre(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag ul(mixed ...$args)
 *
 * # Text-level semantics
 * @method static \KeruyPHP\KeruyHtml\Tags\TagA a(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag abbr(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag b(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag bdi(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag bdo(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag br(array|\Closure ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag cite(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag code(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagData data(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag dfn(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag em(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag i(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag kbd(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag mark(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagQ q(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag rb(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag rp(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag rt(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag rtc(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag ruby(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag s(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag samp(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag small(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag span(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag strong(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag sub(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag sup(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagTime time(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag u(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag wbr(array|\Closure ...$args)
 *
 * # Edits
 * @method static \KeruyPHP\KeruyHtml\Tags\TagDel del(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagIns ins(mixed ...$args)
 *
 * # Interactive
 * @method static \KeruyPHP\KeruyHtml\Tags\TagDetails details(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagDialog dialog(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagMenu menu(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag summary(mixed ...$args)
 *
 * # Scripting
 * @method static \KeruyPHP\KeruyHtml\Tags\TagCanvas canvas(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag noscript(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagScript script(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag template(mixed ...$args)
 *
 * # Tables
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag caption(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag col(array|\Closure ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag colgroup(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag table(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag tbody(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagTd td(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag tfoot(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagTh th(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag thead(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag tr(mixed ...$args)
 *
 * # Forms
 * @method static \KeruyPHP\KeruyHtml\Tags\TagButton button(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag datalist(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagFieldset fieldset(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagForm form(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagInput input(array|\Closure ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagLabel label(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag legend(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagMeter meter(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagOptgroup optgroup(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagOption option(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagOutput output(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagProgress progress(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagSelect select(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagTextarea textarea(mixed ...$args)
 *
 * # Embedded content
 * @method static \KeruyPHP\KeruyHtml\Tags\TagArea area(array|\Closure ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagAudio audio(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagEmbed embed(array|\Closure ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag iframe(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagImg img(array|\Closure ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagMap map(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagObject object(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagParam param(array|\Closure ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\Tag picture(mixed ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagSource source(array|\Closure ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagTrack track(array|\Closure ...$args)
 * @method static \KeruyPHP\KeruyHtml\Tags\TagVideo video(mixed ...$args)
 */
class Html
{
    private static array $tagClasses = [
        'html' => Tags\TagHtml::class,
        'base' => Tags\TagBase::class,
        'link' => Tags\TagLink::class,
        'meta' => Tags\TagMeta::class,
        'style' => Tags\TagStyle::class,
        'footer' => Tags\TagFooter::class,
        'li' => Tags\TagLi::class,
        'ol' => Tags\TagOl::class,
        'div' => Tags\TagDiv::class,
        'a' => Tags\TagA::class,
        'main' => Tags\TagMain::class,
        'data' => Tags\TagData::class,
        'q' => Tags\TagQ::class,
        'time' => Tags\TagTime::class,
        'ins' => Tags\TagIns::class,
        'del' => Tags\TagDel::class,
        'dialog' => Tags\TagDialog::class,
        'details' => Tags\TagDetails::class,
        'menu' => Tags\TagMenu::class,
        'canvas' => Tags\TagCanvas::class,
        'script' => Tags\TagScript::class,
        'td' => Tags\TagTd::class,
        'th' => Tags\TagTh::class,
        'button' => Tags\TagButton::class,
        'fieldset' => Tags\TagFieldset::class,
        'form' => Tags\TagForm::class,
        'input' => Tags\TagInput::class,
        'label' => Tags\TagLabel::class,
        'meter' => Tags\TagMeter::class,
        'optgroup' => Tags\TagOptgroup::class,
        'option' => Tags\TagOption::class,
        'output' => Tags\TagOutput::class,
        'progress' => Tags\TagProgress::class,
        'select' => Tags\TagSelect::class,
        'textarea' => Tags\TagTextarea::class,
        'area' => Tags\TagArea::class,
        'audio' => Tags\TagAudio::class,
        'embed' => Tags\TagEmbed::class,
        'img' => Tags\TagImg::class,
        'map' => Tags\TagMap::class,
        'param' => Tags\TagParam::class,
        'object' => Tags\TagObject::class,
        'source' => Tags\TagSource::class,
        'track' => Tags\TagTrack::class,
        'video' => Tags\TagVideo::class,
    ];

    private function __construct()
    {
    }

    public static function __callStatic(string $tag, array $args): HtmlElement
    {
        return self::tag($tag, $args);
    }

    public static function doctype(): HtmlRaw
    {
        return HtmlUtil::raw('<!DOCTYPE html>' . PHP_EOL);
    }

    public static function fragment(mixed ...$children): HtmlFragment
    {
        return HtmlContext::mount(static fn(): HtmlFragment => new HtmlFragment(...$children));
    }

    public static function registerTag(string $tag, string $class): void
    {
        self::$tagClasses[strtolower($tag)] = $class;
    }

    public static function tag(string $tag, array $args): HtmlElement
    {
        return HtmlContext::mount(static function () use ($tag, $args): HtmlElement {
            $class = self::$tagClasses[strtolower($tag)] ?? Tags\Tag::class;
            $element = new $class($tag);
            if (isset($args[0]) && is_array($args[0]) && !is_callable($args[0])) {
                $element->attrs(array_shift($args));
            }
            if ($args !== []) {
                $element->append(...$args);
            }

            return $element;
        });
    }
}

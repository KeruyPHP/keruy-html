<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyHtml;

use KeruyPHP\KeruyHtml\Tags\Tag;
use KeruyPHP\KeruyHtml\Tags\TagA;
use KeruyPHP\KeruyHtml\Tags\TagArea;
use KeruyPHP\KeruyHtml\Tags\TagAudio;
use KeruyPHP\KeruyHtml\Tags\TagBase;
use KeruyPHP\KeruyHtml\Tags\TagButton;
use KeruyPHP\KeruyHtml\Tags\TagCanvas;
use KeruyPHP\KeruyHtml\Tags\TagData;
use KeruyPHP\KeruyHtml\Tags\TagDel;
use KeruyPHP\KeruyHtml\Tags\TagDetails;
use KeruyPHP\KeruyHtml\Tags\TagDialog;
use KeruyPHP\KeruyHtml\Tags\TagDiv;
use KeruyPHP\KeruyHtml\Tags\TagEmbed;
use KeruyPHP\KeruyHtml\Tags\TagFieldset;
use KeruyPHP\KeruyHtml\Tags\TagForm;
use KeruyPHP\KeruyHtml\Tags\TagFooter;
use KeruyPHP\KeruyHtml\Tags\TagHtml;
use KeruyPHP\KeruyHtml\Tags\TagImg;
use KeruyPHP\KeruyHtml\Tags\TagInput;
use KeruyPHP\KeruyHtml\Tags\TagIns;
use KeruyPHP\KeruyHtml\Tags\TagLabel;
use KeruyPHP\KeruyHtml\Tags\TagLi;
use KeruyPHP\KeruyHtml\Tags\TagLink;
use KeruyPHP\KeruyHtml\Tags\TagMap;
use KeruyPHP\KeruyHtml\Tags\TagMain;
use KeruyPHP\KeruyHtml\Tags\TagMenu;
use KeruyPHP\KeruyHtml\Tags\TagMeta;
use KeruyPHP\KeruyHtml\Tags\TagMeter;
use KeruyPHP\KeruyHtml\Tags\TagObject;
use KeruyPHP\KeruyHtml\Tags\TagOl;
use KeruyPHP\KeruyHtml\Tags\TagOptgroup;
use KeruyPHP\KeruyHtml\Tags\TagOption;
use KeruyPHP\KeruyHtml\Tags\TagOutput;
use KeruyPHP\KeruyHtml\Tags\TagParam;
use KeruyPHP\KeruyHtml\Tags\TagProgress;
use KeruyPHP\KeruyHtml\Tags\TagQ;
use KeruyPHP\KeruyHtml\Tags\TagScript;
use KeruyPHP\KeruyHtml\Tags\TagSelect;
use KeruyPHP\KeruyHtml\Tags\TagSource;
use KeruyPHP\KeruyHtml\Tags\TagStyle;
use KeruyPHP\KeruyHtml\Tags\TagTd;
use KeruyPHP\KeruyHtml\Tags\TagTextarea;
use KeruyPHP\KeruyHtml\Tags\TagTh;
use KeruyPHP\KeruyHtml\Tags\TagTime;
use KeruyPHP\KeruyHtml\Tags\TagTrack;
use KeruyPHP\KeruyHtml\Tags\TagVideo;

/**
 * # Root
 */

/**
 * @param callable(TagHtml):void $children
 * @method static TagHtml html(mixed ...$children)
 */

/**
 * # Metadata
 */

/**
 * @param callable(TagBase):void $setting
 * @method static TagBase base(mixed ...$setting)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag head(mixed ...$children)
 */

/**
 * @param callable(TagLink):void $setting
 * @method static TagLink link(mixed ...$setting)
 */

/**
 * @param callable(TagMeta):void $setting
 * @method static TagMeta meta(mixed ...$setting)
 */

/**
 * @param callable(TagStyle):void $children
 * @method static TagStyle style(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag title(mixed ...$children)
 */

/**
 * # Sections
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag address(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag article(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag aside(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag body(mixed ...$children)
 */

/**
 * @param callable(TagFooter):void $children
 * @method static TagFooter footer(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag header(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag h1(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag h2(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag h3(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag h4(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag h5(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag h6(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag nav(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag section(mixed ...$children)
 */

/**
 * # Grouping
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag blockquote(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag dd(mixed ...$children)
 */

/**
 * @param callable(TagDiv):void $children
 * @method static TagDiv div(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag dl(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag dt(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag figcaption(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag figure(mixed ...$children)
 */

/**
 * @param callable(Tag):void $setting
 * @method static Tag hr(mixed ...$setting)
 */

/**
 * @param callable(TagLi):void $children
 * @method static TagLi li(mixed ...$children)
 */

/**
 * @param callable(TagMain):void $children
 * @method static TagMain main(mixed ...$children)
 */

/**
 * @param callable(TagOl):void $children
 * @method static TagOl ol(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag p(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag pre(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag ul(mixed ...$children)
 */

/**
 * # Text-level semantics
 */

/**
 * @param callable(TagA):void $children
 * @method static TagA a(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag abbr(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag b(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag bdi(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag bdo(mixed ...$children)
 */

/**
 * @param callable(Tag):void $setting
 * @method static Tag br(mixed ...$setting)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag cite(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag code(mixed ...$children)
 */

/**
 * @param callable(TagData):void $children
 * @method static TagData data(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag dfn(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag em(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag i(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag kbd(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag mark(mixed ...$children)
 */

/**
 * @param callable(TagQ):void $children
 * @method static TagQ q(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag rb(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag rp(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag rt(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag rtc(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag ruby(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag s(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag samp(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag small(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag span(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag strong(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag sub(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag sup(mixed ...$children)
 */

/**
 * @param callable(TagTime):void $children
 * @method static TagTime time(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag u(mixed ...$children)
 */

/**
 * @param callable(Tag):void $setting
 * @method static Tag wbr(mixed ...$setting)
 */

/**
 * # Edits
 */

/**
 * @param callable(TagDel):void $children
 * @method static TagDel del(mixed ...$children)
 */

/**
 * @param callable(TagIns):void $children
 * @method static TagIns ins(mixed ...$children)
 */

/**
 * # Interactive
 */

/**
 * @param callable(TagDetails):void $children
 * @method static TagDetails details(mixed ...$children)
 */

/**
 * @param callable(TagDialog):void $children
 * @method static TagDialog dialog(mixed ...$children)
 */

/**
 * @param callable(TagMenu):void $children
 * @method static TagMenu menu(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag summary(mixed ...$children)
 */

/**
 * # Scripting
 */

/**
 * @param callable(TagCanvas):void $children
 * @method static TagCanvas canvas(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag noscript(mixed ...$children)
 */

/**
 * @param callable(TagScript):void $children
 * @method static TagScript script(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag template(mixed ...$children)
 */

/**
 * # Tables
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag caption(mixed ...$children)
 */

/**
 * @param callable(Tag):void $setting
 * @method static Tag col(mixed ...$setting)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag colgroup(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag table(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag tbody(mixed ...$children)
 */

/**
 * @param callable(TagTd):void $children
 * @method static TagTd td(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag tfoot(mixed ...$children)
 */

/**
 * @param callable(TagTh):void $children
 * @method static TagTh th(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag thead(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag tr(mixed ...$children)
 */

/**
 * # Forms
 */

/**
 * @param callable(TagButton):void $children
 * @method static TagButton button(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag datalist(mixed ...$children)
 */

/**
 * @param callable(TagFieldset):void $children
 * @method static TagFieldset fieldset(mixed ...$children)
 */

/**
 * @param callable(TagForm):void $children
 * @method static TagForm form(mixed ...$children)
 */

/**
 * @param callable(TagInput):void $setting
 * @method static TagInput input(mixed ...$setting)
 */

/**
 * @param callable(TagLabel):void $children
 * @method static TagLabel label(mixed ...$children)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag legend(mixed ...$children)
 */

/**
 * @param callable(TagMeter):void $children
 * @method static TagMeter meter(mixed ...$children)
 */

/**
 * @param callable(TagOptgroup):void $children
 * @method static TagOptgroup optgroup(mixed ...$children)
 */

/**
 * @param callable(TagOption):void $children
 * @method static TagOption option(mixed ...$children)
 */

/**
 * @param callable(TagOutput):void $children
 * @method static TagOutput output(mixed ...$children)
 */

/**
 * @param callable(TagProgress):void $children
 * @method static TagProgress progress(mixed ...$children)
 */

/**
 * @param callable(TagSelect):void $children
 * @method static TagSelect select(mixed ...$children)
 */

/**
 * @param callable(TagTextarea):void $children
 * @method static TagTextarea textarea(mixed ...$children)
 */

/**
 * # Embedded content
 */

/**
 * @param callable(TagArea):void $setting
 * @method static TagArea area(mixed ...$setting)
 */

/**
 * @param callable(TagAudio):void $children
 * @method static TagAudio audio(mixed ...$children)
 */

/**
 * @param callable(TagEmbed):void $setting
 * @method static TagEmbed embed(mixed ...$setting)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag iframe(mixed ...$children)
 */

/**
 * @param callable(TagImg):void $setting
 * @method static TagImg img(mixed ...$setting)
 */

/**
 * @param callable(TagMap):void $children
 * @method static TagMap map(mixed ...$children)
 */

/**
 * @param callable(TagObject):void $children
 * @method static TagObject object(mixed ...$children)
 */

/**
 * @param callable(TagParam):void $setting
 * @method static TagParam param(mixed ...$setting)
 */

/**
 * @param callable(Tag):void $children
 * @method static Tag picture(mixed ...$children)
 */

/**
 * @param callable(TagSource):void $setting
 * @method static TagSource source(mixed ...$setting)
 */

/**
 * @param callable(TagTrack):void $setting
 * @method static TagTrack track(mixed ...$setting)
 */

/**
 * @param callable(TagVideo):void $children
 * @method static TagVideo video(mixed ...$children)
 */
class H extends Html
{

}

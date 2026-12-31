<?php

function my_body_class($classes)
{
    if (is_page()) {
        $page = get_post();
        $classes[] = $page->post_name;
    }
    return $classes;
}
add_filter('body_class', 'my_body_class');


function enqueue_custom_styles_and_scripts() {
    // Google Fonts
    wp_enqueue_style( 'google-fonts', 'https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@0,6..72,400;1,6..72,400;1,6..72,500&family=Noto+Sans+JP:wght@400;500;600;700&family=Noto+Serif+JP:wght@500&family=Roboto:wght@500&display=swap', [], null );

    // Swiper CSS
    wp_enqueue_style( 'swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css', [], null );

    // Main Stylesheet
    wp_enqueue_style( 'main-style', get_template_directory_uri() . '/css/style.css', [], null );

    // jQuery
    wp_enqueue_script( 'jquery-cdn', 'https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js', [], null, true );

    // GSAP Scripts（CDNの3.12.5ではTOPのABOUT USの画像が重ならないため、制作時と同じ3.15.1を読み込む）
    wp_enqueue_script( 'gsap-core', get_template_directory_uri() . '/js/gsap.min.js', [], null, true );
    wp_enqueue_script( 'gsap-scrolltrigger', get_template_directory_uri() . '/js/ScrollTrigger.min.js', ['gsap-core'], null, true );

    // Swiper Script
    wp_enqueue_script( 'swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js', [], null, true );

    // Custom Scripts
    wp_enqueue_script( 'custom-script', get_template_directory_uri() . '/js/script.js', ['jquery-cdn'], null, true );
    wp_enqueue_script( 'custom-gsap-script', get_template_directory_uri() . '/js/gsap.js', ['gsap-core', 'gsap-scrolltrigger'], null, true );

    // お問い合わせページ用（ファイルを追加したら読み込まれる）
    if ( file_exists( get_theme_file_path( 'js/form-validation.js' ) ) ) {
        wp_enqueue_script( 'form-validation-script', get_template_directory_uri() . '/js/form-validation.js', ['jquery-cdn'], null, true );
    }
}

add_action( 'wp_enqueue_scripts', 'enqueue_custom_styles_and_scripts' );

// Google Fontsへの先行接続（preconnect）
function proximo_resource_hints($urls, $relation)
{
    if ($relation === 'preconnect') {
        $urls[] = 'https://fonts.googleapis.com';
        $urls[] = ['href' => 'https://fonts.gstatic.com', 'crossorigin'];
    }
    return $urls;
}
add_filter('wp_resource_hints', 'proximo_resource_hints', 10, 2);



// wppagenaviのカスタマイズ

function custom_wp_pagenavi($html) {
    // ここでHTMLの内容を確認するためにログに出力してみます
    error_log($html);

    // 前へのリンクのテキストを画像に置き換える
    $html = str_replace('class="previouspostslink"', 'class="previouspostslink"', $html);
    $html = str_replace('←', '<img src="' . get_template_directory_uri() . '/img/common/next-arrow.svg" alt="前へ">', $html);

    // 次へのリンクのテキストを画像に置き換える
    $html = str_replace('class="nextpostslink"', 'class="nextpostslink"', $html);
    $html = str_replace('→', '<img src="' . get_template_directory_uri() . '/img/common/next-arrow.svg" alt="次へ">', $html);

    return $html;
}
add_filter('wp_pagenavi', 'custom_wp_pagenavi');


// サンクスページへの遷移
add_action('wp_footer', 'add_thanks_page');
function add_thanks_page()
{ ?>
	<script>
		document.addEventListener('wpcf7mailsent', function(event) {
			location = '<?php echo esc_url(home_url('/contact/thanks/')); ?>'; /* 遷移先のURL */
		}, false);
	</script>
<?php }


/*--------------------------------
テーマの基本設定
--------------------------------*/
function proximo_setup()
{
    add_theme_support('title-tag');
    add_theme_support('html5', ['script', 'style', 'gallery', 'caption']);
    add_image_size('product-thumb', 112, 112, true); // 商品のサムネイル（表示56pxの2倍）

    // 管理画面 > 外観 > メニュー で設定する
    register_nav_menus([
        'header'     => 'ヘッダー（PC）',
        'drawer'     => 'ハンバーガーメニュー（スマホ）',
        'footer'     => 'フッター',
        'footer_sub' => 'フッター下部（Privacy Policyなど）',
    ]);
}
add_action('after_setup_theme', 'proximo_setup');

// <title>：「ページ名 | PROXIMO | キャッチフレーズ」
function proximo_title_parts($parts)
{
    $parts['tagline'] = get_bloginfo('description', 'display');
    if (is_front_page()) {
        $parts = ['title' => get_bloginfo('name', 'display'), 'tagline' => $parts['tagline']];
    }
    return $parts;
}
add_filter('document_title_parts', 'proximo_title_parts');

add_filter('document_title_separator', function () {
    return '|';
});

// ブランド（カテゴリー）ページ：お酒を全件、管理画面の並び順（Post Types Order）で表示する
function proximo_category_query($query)
{
    if (is_admin() || !$query->is_main_query() || !$query->is_category()) return;
    $query->set('posts_per_page', -1);
    $query->set('orderby', ['menu_order' => 'ASC', 'date' => 'DESC']);
}
add_action('pre_get_posts', 'proximo_category_query');

// 本文を使わない画面（お酒・TOP・ABOUT US）は、入力欄だけのシンプルな編集画面にする
function proximo_use_block_editor($use, $post)
{
    if ($post->post_type === 'post') return false;
    if ($post->post_type === 'page' && ((int) get_option('page_on_front') === $post->ID || $post->post_name === 'about-us')) return false;
    return $use;
}
add_filter('use_block_editor_for_post', 'proximo_use_block_editor', 10, 2);


/*--------------------------------
テンプレート用の関数
--------------------------------*/
// 片方だけで改行する印。管理画面のボタンで入力し、表示する時に<br>に変わる
const PROXIMO_BREAKS = [
    '【スマホ改行】' => '<br class="sp">',
    '【PC改行】'     => '<br class="pc">',
];

// テキスト：改行と、上の印を<br>にして出力する（<br class="sp">などを直接書いてもよい）
function proximo_text($text)
{
    echo strtr(nl2br(wp_kses_post(trim((string) $text))), PROXIMO_BREAKS);
}

// ACFのリンクフィールドから、href・targetを出力する
function proximo_link_attrs($link)
{
    printf('href="%s"', esc_url($link['url']));
    if (!empty($link['target'])) {
        printf(' target="%s" rel="noopener noreferrer"', esc_attr($link['target']));
    }
}

// 画像IDから<img>を出力する。altはメディアの「代替テキスト」、未入力なら$args['alt']を使う
// $args['placeholder']をtrueにすると、画像がない時に「NO IMAGE」のダミー画像を出す
function proximo_image($id, $class, $args = [], $size = 'large')
{
    $src = $id ? wp_get_attachment_image_src($id, $size) : false;
    if (!$src) {
        if (empty($args['placeholder'])) return;
        $id  = 0;
        $src = [get_theme_file_uri('img/no-image.svg'), 800, 800];
    }

    $alt = '';
    if (empty($args['decorative'])) {
        $alt = ($id ? get_post_meta($id, '_wp_attachment_image_alt', true) : '') ?: ($args['alt'] ?? '');
    }
    printf(
        '<img class="%s" src="%s" alt="%s" width="%d" height="%d"%s>',
        esc_attr($class),
        esc_url($src[0]),
        esc_attr($alt),
        $src[1],
        $src[2],
        empty($args['lazy']) ? '' : ' loading="lazy"'
    );
}

// 背景画像をCSS変数で渡す（SP用が未設定なら、PC用をSPでも使う）
function proximo_bg_style($pc_id, $sp_id = 0)
{
    $pc = $pc_id ? wp_get_attachment_image_url($pc_id, 'full') : '';
    $sp = $sp_id ? wp_get_attachment_image_url($sp_id, 'full') : $pc;
    $style = '';
    if ($sp) $style .= "--bg-sp: url('" . esc_url_raw($sp) . "');";
    if ($pc) $style .= "--bg-pc: url('" . esc_url_raw($pc) . "');";
    if ($style) echo 'style="' . esc_attr($style) . '"';
}

// TOPのOUR BRANDSに出すカテゴリー（「未分類」と、非表示にしたものは除く）
function proximo_get_brands()
{
    $terms = get_terms(['taxonomy' => 'category', 'hide_empty' => false, 'parent' => 0]);
    if (is_wp_error($terms)) return [];

    $terms = array_filter($terms, function ($term) {
        return $term->slug !== 'uncategorized' && get_term_meta($term->term_id, 'show_on_top', true) !== '0';
    });

    return proximo_sort_terms($terms);
}

// カテゴリーを表示順（管理画面のカテゴリー一覧で並べ替えた順）に並べる。未設定のものは後ろにまわす
function proximo_sort_terms($terms)
{
    $order = function ($term) {
        $value = get_term_meta($term->term_id, 'card_order', true);
        return is_numeric($value) ? (float) $value : INF;
    };
    usort($terms, function ($a, $b) use ($order) {
        return [$order($a), $a->term_id] <=> [$order($b), $b->term_id];
    });
    return $terms;
}

// OUR BRANDSのPC配置：1行ごとの枚数を返す（例：7件 → [2, 3, 2]）
function proximo_brand_rows($count)
{
    $patterns = [4 => [2, 2], 5 => [2, 3], 7 => [2, 3, 2], 8 => [2, 3, 3]];
    if (isset($patterns[$count])) return $patterns[$count];

    // それ以外は上から3枚ずつ。最後が1枚になる時は、一つ上の行から1枚移して2枚・2枚にする
    $rows = $count > 0 ? array_map('count', array_chunk(range(1, $count), 3)) : [];
    $last = count($rows) - 1;
    if ($last > 0 && $rows[$last] === 1) {
        $rows[$last - 1] = 2;
        $rows[$last]     = 2;
    }
    return $rows;
}

// 3枚に満たない行の先頭のカードにつけるクラスを返す（[カードの番号 => クラス]）
function proximo_brand_row_classes($count)
{
    $classes = [];
    $index   = 0;
    foreach (proximo_brand_rows($count) as $size) {
        if ($size < 3) $classes[$index] = " brands__item--row{$size}";
        $index += $size;
    }
    return $classes;
}

// メニューを出力する。見た目は、メニュー項目ごとの「表示タイプ」で切り替える
function proximo_nav($location, $block, $link_class = '')
{
    $locations = get_nav_menu_locations();
    $items = empty($locations[$location]) ? [] : wp_get_nav_menu_items($locations[$location]);

    foreach ($items ?: [] as $item) {
        $type  = get_post_meta($item->ID, 'link_style', true);
        $class = $link_class ?: "{$block}__link";
        $label = esc_html($item->title);

        // ブランド一覧：PCはメガメニュー、スマホはアコーディオンで表示する（フッターは普通のリンク）
        $brands = $type === 'brands' && $block !== 'footer' ? proximo_get_brands() : [];
        if ($brands) {
            $block === 'header' ? proximo_mega_menu($item, $brands) : proximo_brand_accordion($item, $brands);
            continue;
        }

        if ($type === 'icon') {
            $class = "{$block}__sns";
            $icon  = wp_get_attachment_image_url((int) get_post_meta($item->ID, 'link_icon', true), 'full') ?: get_theme_file_uri('img/icon_instagram.svg');
            $label = sprintf('<img src="%s" alt="%s" width="20" height="20">', esc_url($icon), esc_attr($item->title));
        } elseif ($type === 'button') {
            $class = "{$block}__contact";
        } elseif ($type === 'global' && $block === 'footer') {
            $class .= ' footer__link--global';
            $label .= sprintf('<img class="footer__link-icon" src="%s" alt="" width="24" height="24">', esc_url(get_theme_file_uri('img/icon_global.svg')));
        }

        printf(
            '<a class="%s" href="%s"%s>%s</a>',
            esc_attr($class),
            esc_url($item->url),
            $item->target ? ' target="' . esc_attr($item->target) . '" rel="noopener noreferrer"' : '',
            $label
        );
    }
}

// ヘッダー（PC）：ホバーすると、ブランドの画像と名前を表示する
function proximo_mega_menu($item, $brands)
{
    // 列数：4件までは1行。5・6・9件は3列（最後の行が1件だけになるのを防ぐ）、それ以外は4列
    $count   = count($brands);
    $columns = in_array($count, [5, 6, 9], true) ? 3 : min($count, 4); ?>
    <div class="header__mega js-mega">
        <a class="header__link" href="<?php echo esc_url($item->url); ?>"><?php echo esc_html($item->title); ?></a>
        <div class="header__mega-panel">
            <ul class="header__mega-list" style="--columns: <?php echo (int) $columns; ?>;">
                <?php foreach ($brands as $brand) : ?>
                    <li class="header__mega-item">
                        <a class="header__mega-link" href="<?php echo esc_url(get_category_link($brand)); ?>">
                            <?php proximo_image(get_field('card_image', $brand), 'header__mega-img', ['decorative' => true, 'placeholder' => true, 'lazy' => true], 'thumbnail'); ?>
                            <span class="header__mega-name"><?php echo esc_html($brand->name); ?></span>
                            <svg class="header__mega-arrow" viewBox="0 0 8 14" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path d="M1 1l6 6-6 6" />
                            </svg>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
<?php }

// ハンバーガーメニュー（スマホ）：タップすると、ブランドの名前を開閉する
function proximo_brand_accordion($item, $brands)
{ ?>
    <div class="drawer__accordion">
        <button class="drawer__link drawer__toggle js-accordion" type="button" aria-expanded="false" aria-controls="drawer-brands">
            <?php echo esc_html($item->title); ?>
            <svg class="drawer__toggle-icon" viewBox="0 0 14 8" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path d="M1 1l6 6 6-6" />
            </svg>
        </button>
        <div class="drawer__panel" id="drawer-brands">
            <ul class="drawer__sublist">
                <?php foreach ($brands as $brand) : ?>
                    <li><a class="drawer__sublink" href="<?php echo esc_url(get_category_link($brand)); ?>"><?php echo esc_html($brand->name); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
<?php }

// フッター上の流れる画像群。スマホは同じ画像を上下2段にして、下段を逆向きに流す
function proximo_gallery($type, $id, $block, $modifier = '')
{
    $images = proximo_get_images($type, $id, 'gallery_pc');
    if (!$images) return;

    // 上下で同じ画像が縦に並んで始まらないよう、下段は半分ずらした位置から始める
    $half   = intdiv(count($images), 2);
    $bottom = array_merge(array_slice($images, $half), array_slice($images, 0, $half));

    $sp   = '(max-width: 767.98px)';
    $rows = [
        ['sp-top', $images, $sp, '', ''],
        ['sp-bottom', $bottom, $sp, ' data-reverse', $modifier ? " {$block}__row--{$modifier}" : ''],
        ['pc', $images, '(min-width: 768px)', '', ''],
    ];

    echo '<div class="' . esc_attr($block) . '">';
    foreach ($rows as [$name, $row_images, $media, $attr, $extra]) {
        printf('<div class="%s swiper js-marquee" data-media="%s"%s>', esc_attr("{$block}__row {$block}__row--{$name}{$extra}"), esc_attr($media), $attr);
        printf('<div class="%s swiper-wrapper">', esc_attr("{$block}__list"));
        foreach ($row_images as $image) {
            proximo_image($image, "{$block}__img swiper-slide", ['lazy' => true]);
        }
        echo '</div></div>';
    }
    echo '</div>';
}


/*--------------------------------
画像の繰り返しフィールド（ACF無料版にはないため自作）
枚数は無制限。画像IDの配列を、投稿・カテゴリーのメタ情報に保存する
--------------------------------*/
// 表示する場所ごとのフィールド：[キー => [ラベル, 説明]]
function proximo_image_fields($place)
{
    if ($place === 'product') {
        return ['product_images' => ['商品画像', '1枚目が最初に表示されます。サムネイルは自動で作られます。']];
    }
    return ['gallery_pc' => ['画像（PC・スマホ共通）', '左から順に並びます。スマホでは同じ画像が上下2段になり、下段は逆向きに流れます。']];
}

// 保存された画像IDを取得する（メディアから削除済みのものは除く）
function proximo_get_images($type, $id, $key)
{
    $ids = get_metadata($type, $id, $key, true);
    return is_array($ids) ? array_values(array_filter($ids, 'wp_attachment_is_image')) : [];
}

function proximo_image_row($key, $id = 0)
{ ?>
    <li class="proximo-images__row">
        <span class="proximo-images__handle dashicons dashicons-menu" title="ドラッグで並び替え"></span>
        <img class="proximo-images__img" src="<?php echo $id ? esc_url(wp_get_attachment_image_url($id, 'thumbnail')) : ''; ?>" alt="">
        <input type="hidden" name="proximo_images[<?php echo esc_attr($key); ?>][]" value="<?php echo $id ? (int) $id : ''; ?>">
        <button type="button" class="button js-images-change">画像を変更</button>
        <button type="button" class="button-link button-link-delete js-images-remove">削除</button>
    </li>
<?php }

function proximo_image_repeater($type, $id, $place)
{
    wp_nonce_field('proximo_images', 'proximo_images_nonce', false);
    foreach (proximo_image_fields($place) as $key => [$label, $description]) : ?>
        <div class="proximo-images js-images">
            <p><strong><?php echo esc_html($label); ?></strong><br><span class="description"><?php echo esc_html($description); ?></span></p>
            <ul class="proximo-images__list js-images-list">
                <?php foreach (proximo_get_images($type, $id, $key) as $image) proximo_image_row($key, $image); ?>
            </ul>
            <template><?php proximo_image_row($key); ?></template>
            <button type="button" class="button button-primary js-images-add">画像を追加（複数選択可）</button>
        </div>
    <?php endforeach;
}

function proximo_save_images($type, $id, $place)
{
    if (!isset($_POST['proximo_images_nonce']) || !wp_verify_nonce(sanitize_key($_POST['proximo_images_nonce']), 'proximo_images')) return;

    $posted = isset($_POST['proximo_images']) && is_array($_POST['proximo_images']) ? wp_unslash($_POST['proximo_images']) : [];
    foreach (array_keys(proximo_image_fields($place)) as $key) {
        $ids = array_values(array_filter(array_map('absint', (array) ($posted[$key] ?? []))));
        update_metadata($type, $id, $key, $ids);
    }
}

// お酒（投稿）・TOPページの編集画面
add_action('add_meta_boxes', function ($post_type, $post) {
    if ($post_type === 'post') {
        add_meta_box('proximo-images', '商品画像', function ($post) {
            proximo_image_repeater('post', $post->ID, 'product');
        }, 'post', 'normal', 'high');
    } elseif ($post_type === 'page' && (int) get_option('page_on_front') === $post->ID) {
        add_meta_box('proximo-images', 'ギャラリー（フッター上の流れる画像）', function ($post) {
            proximo_image_repeater('post', $post->ID, 'gallery');
        }, 'page', 'normal', 'default');
    }
}, 10, 2);

add_action('save_post', function ($post_id, $post) {
    if (wp_is_post_autosave($post_id) || wp_is_post_revision($post_id) || !current_user_can('edit_post', $post_id)) return;
    if ($post->post_type === 'post') {
        proximo_save_images('post', $post_id, 'product');
    } elseif ($post->post_type === 'page' && (int) get_option('page_on_front') === $post_id) {
        proximo_save_images('post', $post_id, 'gallery');
    }
}, 10, 2);

// カテゴリーの編集画面
add_action('category_edit_form_fields', function ($term) { ?>
    <tr class="form-field">
        <th scope="row">ギャラリー<br>（フッター上の流れる画像）</th>
        <td><?php proximo_image_repeater('term', $term->term_id, 'gallery'); ?></td>
    </tr>
<?php }, 20);

add_action('edited_category', function ($term_id) {
    if (current_user_can('edit_term', $term_id)) proximo_save_images('term', $term_id, 'gallery');
});


/*--------------------------------
改行ボタン：「スマホだけ改行」「PCだけ改行」の印を、カーソルの位置に入れる
--------------------------------*/
function proximo_break_buttons()
{
    [$sp, $pc] = array_keys(PROXIMO_BREAKS); ?>
    <div class="proximo-breaks">
        <button type="button" class="button button-small js-break" data-mark="<?php echo esc_attr($sp); ?>">スマホだけ改行</button>
        <button type="button" class="button button-small js-break" data-mark="<?php echo esc_attr($pc); ?>">PCだけ改行</button>
    </div>
<?php }

// ACFの複数行テキストの上に表示する（優先度9：入力欄より先に出力）
add_action('acf/render_field/type=textarea', function ($field) {
    if (str_starts_with($field['key'], 'field_px_')) proximo_break_buttons();
}, 9);

add_action('admin_enqueue_scripts', function ($hook) {
    if (!in_array($hook, ['post.php', 'post-new.php', 'term.php', 'edit-tags.php'], true)) return;
    wp_enqueue_script('proximo-admin-breaks', get_theme_file_uri('js/admin-breaks.js'), ['jquery'], '1.0.0', true);
    wp_add_inline_style('common', '.proximo-breaks { display: flex; gap: 8px; margin: 0 0 8px; }');
});


/*--------------------------------
会社情報の繰り返しフィールド（ABOUT USページ）
行数は無制限。[['term' => 項目名, 'desc' => 内容], ...] を投稿のメタ情報に保存する
--------------------------------*/
function proximo_get_company_rows($post_id)
{
    $rows = get_post_meta($post_id, 'company_rows', true);
    return is_array($rows) ? $rows : [];
}

function proximo_company_row($row = ['term' => '', 'desc' => ''])
{ ?>
    <li class="proximo-images__row proximo-rows__row">
        <span class="proximo-images__handle dashicons dashicons-menu" title="ドラッグで並び替え"></span>
        <input class="proximo-rows__term" type="text" name="proximo_company[term][]" value="<?php echo esc_attr($row['term']); ?>" placeholder="項目名" aria-label="項目名">
        <div class="proximo-rows__desc js-breaks">
            <?php proximo_break_buttons(); ?>
            <textarea class="widefat" name="proximo_company[desc][]" rows="2" placeholder="内容" aria-label="内容"><?php echo esc_textarea($row['desc']); ?></textarea>
        </div>
        <button type="button" class="button-link button-link-delete js-images-remove">削除</button>
    </li>
<?php }

// ACFの「会社情報」タブの中に表示する
add_action('acf/render_field/key=field_px_company_rows', function () {
    wp_nonce_field('proximo_company', 'proximo_company_nonce', false); ?>
    <div class="js-rows">
        <p class="description">「行を追加」で増やせます。左端のアイコンをドラッグすると並び替えできます。<br>Enterの改行は、PC・スマホの両方に反映されます。片方だけ改行したい時は、その位置にカーソルを置いてボタンを押してください。</p>
        <ul class="proximo-images__list proximo-rows__list js-rows-list">
            <?php array_map('proximo_company_row', proximo_get_company_rows(get_the_ID())); ?>
        </ul>
        <template><?php proximo_company_row(); ?></template>
        <button type="button" class="button button-primary js-rows-add">行を追加</button>
    </div>
<?php });

add_action('save_post_page', function ($post_id) {
    if (wp_is_post_autosave($post_id) || !current_user_can('edit_post', $post_id)) return;
    if (!isset($_POST['proximo_company_nonce']) || !wp_verify_nonce(sanitize_key($_POST['proximo_company_nonce']), 'proximo_company')) return;

    $posted = isset($_POST['proximo_company']) && is_array($_POST['proximo_company']) ? wp_unslash($_POST['proximo_company']) : [];
    $descs  = (array) ($posted['desc'] ?? []);
    $rows   = [];
    foreach ((array) ($posted['term'] ?? []) as $i => $term) {
        $row = [
            'term' => trim(wp_kses_post($term)),
            'desc' => trim(wp_kses_post($descs[$i] ?? '')),
        ];
        if ($row['term'] !== '' || $row['desc'] !== '') $rows[] = $row; // 空の行は保存しない
    }
    update_post_meta($post_id, 'company_rows', wp_slash($rows));
});


/*--------------------------------
繰り返しフィールド共通：管理画面のJS・CSS
--------------------------------*/
add_action('admin_enqueue_scripts', function ($hook) {
    if (!in_array($hook, ['post.php', 'post-new.php', 'term.php'], true)) return;
    wp_enqueue_media();
    wp_enqueue_script('proximo-admin-images', get_theme_file_uri('js/admin-images.js'), ['jquery', 'jquery-ui-sortable'], '1.1.0', true);
    wp_add_inline_style('common', '
        .proximo-images { padding-top: 8px; }
        .proximo-images + .proximo-images { margin-top: 24px; }
        .proximo-images__list { margin: 0 0 12px; max-width: 640px; }
        .proximo-images__row { display: flex; align-items: center; gap: 12px; padding: 8px; margin: 0 0 -1px; background: #fff; border: 1px solid #dcdcde; }
        .proximo-images__handle { cursor: move; color: #8c8f94; }
        .proximo-images__img { width: 64px; height: 64px; object-fit: cover; background: #f0f0f1; }
        .proximo-images__row .js-images-remove { margin-left: auto; }
        .proximo-rows__list { max-width: none; }
        .proximo-rows__row { align-items: flex-start; }
        .proximo-rows__row .proximo-rows__term { flex: 0 1 25%; }
        .proximo-rows__row .proximo-rows__desc { flex: 1; }
        .proximo-rows__row .js-images-remove { flex: none; }
    ');
});


/*--------------------------------
投稿一覧：カテゴリーをプルダウンで直接変更できるようにする（選ぶとすぐ保存）
--------------------------------*/
add_filter('manage_post_posts_columns', function ($columns) {
    $new = [];
    foreach ($columns as $key => $label) {
        $new[$key === 'categories' ? 'proximo_category' : $key] = $label;
    }
    return $new;
});

add_action('manage_post_posts_custom_column', function ($column, $post_id) {
    if ($column !== 'proximo_category') return;

    $current = get_the_category($post_id);
    $names   = implode('、', wp_list_pluck($current, 'name'));
    if (!current_user_can('edit_post', $post_id)) {
        echo esc_html($names);
        return;
    }

    printf(
        '<select class="js-category-select" data-post="%d" data-nonce="%s" aria-label="%s">',
        $post_id,
        esc_attr(wp_create_nonce("proximo_category_{$post_id}")),
        esc_attr('「' . get_the_title($post_id) . '」のカテゴリー')
    );
    // 複数のカテゴリーがついている時は、選び直すまで今の設定を保つ
    if (count($current) !== 1) {
        printf('<option value="" selected disabled>%s</option>', esc_html($names ?: '未設定'));
    }
    foreach (get_categories(['hide_empty' => false]) as $term) {
        printf(
            '<option value="%d"%s>%s</option>',
            $term->term_id,
            selected(count($current) === 1 && $current[0]->term_id === $term->term_id, true, false),
            esc_html($term->name)
        );
    }
    echo '</select> <span class="proximo-category-status" role="status"></span>';
}, 10, 2);

add_action('wp_ajax_proximo_set_category', function () {
    $post_id = absint($_POST['post_id'] ?? 0);
    $term_id = absint($_POST['term_id'] ?? 0);
    check_ajax_referer("proximo_category_{$post_id}", 'nonce');

    if (get_post_type($post_id) !== 'post' || !current_user_can('edit_post', $post_id) || !term_exists($term_id, 'category')) {
        wp_send_json_error(null, 403);
    }
    $result = wp_set_post_terms($post_id, [$term_id], 'category');
    if (!$result || is_wp_error($result)) wp_send_json_error(null, 500);
    wp_send_json_success();
});

add_action('admin_enqueue_scripts', function ($hook) {
    if ($hook !== 'edit.php' || get_current_screen()->post_type !== 'post') return;
    wp_enqueue_script('proximo-admin-category', get_theme_file_uri('js/admin-category.js'), ['jquery'], '1.0.0', true);
    wp_add_inline_style('common', '.fixed .column-proximo_category { width: 15%; } .js-category-select { max-width: 100%; }');
});


/*--------------------------------
管理画面：「投稿」を「お酒」に変更する（名前とアイコン）
--------------------------------*/
add_filter('register_post_type_args', function ($args, $post_type) {
    if ($post_type !== 'post') return $args;

    $args['labels'] = array_merge($args['labels'] ?? [], [
        'name'               => 'お酒',
        'singular_name'      => 'お酒',
        'menu_name'          => 'お酒',
        'name_admin_bar'     => 'お酒',
        'all_items'          => 'お酒一覧',
        'add_new'            => 'お酒を追加',
        'add_new_item'       => 'お酒を追加',
        'new_item'           => '新しいお酒',
        'edit_item'          => 'お酒を編集',
        'view_item'          => 'お酒を表示',
        'view_items'         => 'お酒を表示',
        'search_items'       => 'お酒を検索',
        'not_found'          => 'お酒が見つかりませんでした。',
        'not_found_in_trash' => 'ゴミ箱にお酒はありません。',
    ]);

    // ボトルのアイコン（色は管理画面の配色に合わせて自動で変わる）
    $icon = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path fill="#a7aaad" fill-rule="evenodd" d="M8 1h4v2H8zM8.5 4h3v3c0 1.2 2.5 1.8 2.5 4v6.5c0 .8-.7 1.5-1.5 1.5h-5C6.7 19 6 18.3 6 17.5V11c0-2.2 2.5-2.8 2.5-4zM7.5 11.5v4h5v-4z"/></svg>';
    $args['menu_icon'] = 'data:image/svg+xml;base64,' . base64_encode($icon);
    return $args;
}, 10, 2);

// WordPress本体のCSSが .menu-icon-post の背景画像を消すため、クラスを外してアイコンを表示させる
add_action('admin_menu', function () {
    global $menu;
    foreach ($menu as $i => $item) {
        if ($item[2] === 'edit.php') {
            $menu[$i][4] = str_replace('menu-icon-post', '', $item[4]);
        }
    }
}, 999);


/*--------------------------------
カテゴリー一覧：ドラッグ&ドロップで並べ替える（TOPのOUR BRANDSの順番になる）
Post Types Orderはカテゴリーに対応していないため自作
--------------------------------*/
// 列の見出しでの並べ替え中・検索中は、ドラッグできないようにする
function proximo_can_sort_categories()
{
    return current_user_can('manage_categories') && empty($_GET['orderby']) && empty($_GET['s']);
}

// 一覧を表示順で並べる
add_filter('get_terms', function ($terms, $taxonomies, $args) {
    global $pagenow;
    if (!is_admin() || $pagenow !== 'edit-tags.php' || $taxonomies !== ['category'] || $args['fields'] !== 'all' || !proximo_can_sort_categories()) return $terms;
    return proximo_sort_terms($terms);
}, 10, 3);

add_filter('manage_edit-category_columns', function ($columns) {
    if (!proximo_can_sort_categories()) return $columns;
    $new = [];
    foreach ($columns as $key => $label) {
        if ($key === 'name') $new['proximo_order'] = '<span class="screen-reader-text">並べ替え</span>';
        $new[$key] = $label;
    }
    return $new;
});

add_filter('manage_category_custom_column', function ($content, $column) {
    if ($column !== 'proximo_order') return $content;
    return '<span class="proximo-order-handle dashicons dashicons-menu" title="ドラッグで並べ替え"></span>';
}, 10, 2);

add_action('wp_ajax_proximo_sort_categories', function () {
    check_ajax_referer('proximo_sort_categories', 'nonce');
    if (!current_user_can('manage_categories')) wp_send_json_error(null, 403);

    // 今の全体の順番のうち、送られてきたカテゴリーの位置だけを入れ替える（一覧が複数ページでも崩れない）
    $all    = wp_list_pluck(proximo_sort_terms(get_terms(['taxonomy' => 'category', 'hide_empty' => false])), 'term_id');
    $posted = array_values(array_unique(array_intersect(array_map('absint', (array) ($_POST['ids'] ?? [])), $all)));
    if (!$posted) wp_send_json_error(null, 400);

    $queue = $posted;
    foreach ($all as $i => $id) {
        $new_id = in_array($id, $posted, true) ? array_shift($queue) : $id;
        update_term_meta($new_id, 'card_order', $i + 1);
    }
    wp_send_json_success();
});

add_action('admin_enqueue_scripts', function ($hook) {
    if ($hook !== 'edit-tags.php' || get_current_screen()->taxonomy !== 'category' || !proximo_can_sort_categories()) return;
    wp_enqueue_script('proximo-admin-category-order', get_theme_file_uri('js/admin-category-order.js'), ['jquery', 'jquery-ui-sortable'], '1.0.0', true);
    wp_localize_script('proximo-admin-category-order', 'proximoCategoryOrder', ['nonce' => wp_create_nonce('proximo_sort_categories')]);
    wp_add_inline_style('common', '
        .column-proximo_order { width: 32px; }
        .proximo-order-handle { cursor: move; color: #8c8f94; }
        .proximo-order-status { min-height: 1.5em; margin: 8px 0; }
    ');
});


/*--------------------------------
ログイン画面のデザイン（sass/login.scss → css/login.css）
パスワード再発行など、wp-login.phpで表示される画面すべてに適用される
--------------------------------*/
add_action('login_enqueue_scripts', function () {
    wp_enqueue_style('proximo-login', get_theme_file_uri('css/login.css'), ['login'], filemtime(get_theme_file_path('css/login.css')));
});

// ロゴのリンク先・テキストを、WordPress.orgからこのサイトに変更する
add_filter('login_headerurl', function () {
    // 再ログイン用の小窓では、小窓の中でサイトが開いてしまわないように移動させない
    return empty($GLOBALS['interim_login']) ? home_url('/') : '#';
});
add_filter('login_headertext', function () {
    return get_bloginfo('name', 'display');
});

// 作業中にログインが切れた時に出る小窓の外枠（中身はcss/login.cssの.interim-login）
add_action('admin_enqueue_scripts', function () {
    wp_add_inline_style('wp-auth-check', '
        #wp-auth-check-wrap #wp-auth-check { background-color: #fff; border-radius: 2px; }
        #wp-auth-check-wrap .wp-auth-check-close:hover,
        #wp-auth-check-wrap .wp-auth-check-close:focus { color: #9c5628; }
    ');
});

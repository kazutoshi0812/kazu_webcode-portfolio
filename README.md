# コーディング規約

HTML、CSS、jQuery で静的ポートフォリオを作る。新規ライブラリは、依頼があるときだけ追加する。

## 構成

- 入口は `index.html`、スクリプトは `js/`
- 画像・動画は既存の `assets/image/` に置く
- jQuery は CDN で読み、自作スクリプトより前に置く
- CSS は FLOCSS で分け、`css/style.css` から次の順に読む

```text
css/
├── foundation/   # リセット、要素の初期スタイル
├── layout/       # ヘッダー、フッター、メインなどページの枠
├── object/
│   ├── component/  # ボタンなど、再利用する部品
│   ├── project/    # このサイト専用のまとまり
│   └── utility/    # 単一目的の補助
└── style.css
```

## クラス名（BEM）

- Block、Element、Modifier は `block__element--modifier`
- レイヤーの接頭辞を付ける。`l-` レイアウト、`c-` コンポーネント、`p-` プロジェクト、`u-` ユーティリティ
- 状態は `is-active` のように `is-` を付ける。スタイル用のクラスとは分ける
- JavaScript から掴む専用の印は `js-` を付け、そこにはスタイルを書かない
- Element の入れ子（`block__item__label`）は作らない

```html
<!-- ✅ GOOD -->
<section class="p-works">
  <a class="p-works__card p-works__card--featured js-works-card" href="works.html">
    <span class="p-works__title">Title</span>
  </a>
</section>
```

## JavaScript

- DOM 操作とイベントは jQuery で書く
- 初期化は `$(function () { ... })` にまとめる
- セレクタは変数に入れて、同じ検索を繰り返さない
- 後から増える要素のイベントは `$(document).on(...)` で受ける
- 見た目の切り替えは `addClass` / `removeClass` / `toggleClass` で行う

```javascript
const $cards = $('.js-works-card');

$cards.on('click', function () {
  $cards.removeClass('is-active');
  $(this).addClass('is-active');
});
```

## HTML / CSS

- ボタンは `button`、リンクは `a` を使う
- 見た目は CSS クラスで指定する
- 幅を増やす前に、スマホ幅とデスクトップ幅で崩れていないか確認する
- CSS は SP ファーストで書く。狭い画面の指定を通常のセレクタに置き、広い画面は `min-width` で上書きする
- `max-width` でスマホ用の指定を後から足さない
- 画面幅の区切りは `$mq-md`（768px 以上）と `$mq-lg`（1201px 以上）。ヘッダーの横並びは `$mq-lg`、それ以外の段組みは `$mq-md`
- `prefers-reduced-motion` など、画面幅以外のメディアクエリはこの限りではない
- CSS を書くとき、ネストは使わない
- CSS を書くとき、`&` は使わない。親セレクタの参照や、`&:hover`、`&--modifier` のような書き方はしない
- セレクタはフラットに書き、疑似クラスや Modifier もセレクタを繰り返して指定する

```css
/* ✅ GOOD */
.p-works__card {
  color: #fff;
}

.p-works__card:hover {
  opacity: 0.7;
}

.p-works__card--featured {
  border-color: #6e5cc5;
}

.p-works__list {
  grid-template-columns: 1fr;
}

@media screen and (min-width: 768px) {
  .p-works__list {
    grid-template-columns: repeat(3, minmax(0, 1fr));
  }
}
```

```css
/* ❌ BAD */
.p-works__card {
  color: #fff;

  &:hover {
    opacity: 0.7;
  }

  &--featured {
    border-color: #6e5cc5;
  }
}
```

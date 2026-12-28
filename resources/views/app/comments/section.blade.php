@if($content->comments_enabled)
<section class="comments-section" id="comments">
  <h2 class="comments-title">نظرات کاربران <span class="comments-count">({{ $comments->count() }})</span></h2>

  @if(session('comment_status'))
    <div class="comment-alert" role="status">{{ session('comment_status') }}</div>
  @endif

  <form class="comment-form" method="POST" action="{{ $storeRoute }}">
    @csrf

    <div class="comment-field">
      <label for="comment-author">نام شما *</label>
      <input type="text" id="comment-author" name="author_name" value="{{ old('author_name') }}" maxlength="100" required>
      @error('author_name') <span class="comment-error">{{ $message }}</span> @enderror
    </div>

    <div class="comment-field">
      <label for="comment-body">متن نظر *</label>
      <textarea id="comment-body" name="body" rows="4" maxlength="2000" required>{{ old('body') }}</textarea>
      @error('body') <span class="comment-error">{{ $message }}</span> @enderror
    </div>

    <button type="submit" class="btn">ثبت نظر</button>
  </form>

  <div class="comment-list">
    @forelse($comments as $comment)
      <div class="comment-item">
        <div class="comment-head">
          <strong>{{ $comment->author_name }}</strong>
          <span>▦ {{ $comment->created_at }}</span>
        </div>
        <div class="comment-text">{!! nl2br(e($comment->body)) !!}</div>
      </div>
    @empty
      <p class="comment-empty">هنوز نظری ثبت نشده است. اولین نظر را شما بنویسید.</p>
    @endforelse
  </div>

  <style>
    .comments-section { margin-top: 40px; padding-top: 28px; border-top: 1px solid #eadcc2; }
    .comments-title { margin: 0 0 18px; color: var(--navy); font-size: 1.4rem; }
    .comments-count { color: var(--muted); font-size: .95rem; font-weight: 400; }
    .comment-alert { background: #e8f6f2; border: 1px solid var(--turquoise); color: var(--blue); padding: 10px 16px; border-radius: 8px; margin-bottom: 18px; }
    .comment-form { background: var(--white); border: 1px solid var(--border); border-radius: 8px; padding: 20px; margin-bottom: 26px; }
    .comment-field { margin-bottom: 14px; }
    .comment-field label { display: block; margin-bottom: 6px; color: var(--navy); font-weight: 600; }
    .comment-field input, .comment-field textarea { width: 100%; border: 1px solid #d7c7a8; border-radius: 6px; padding: 9px 12px; background: #fffdf8; color: var(--ink); font: inherit; }
    .comment-field input:focus, .comment-field textarea:focus { outline: none; border-color: var(--turquoise); }
    .comment-field textarea { resize: vertical; line-height: 1.9; }
    .comment-error { display: block; margin-top: 4px; color: #b3261e; font-size: .88rem; }
    .comment-item { background: var(--white); border: 1px solid var(--border); border-radius: 8px; padding: 16px 20px; margin-bottom: 14px; }
    .comment-head { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 8px; color: var(--navy); }
    .comment-head span { color: var(--muted); font-size: .85rem; }
    .comment-text { line-height: 2; word-wrap: break-word; overflow-wrap: break-word; }
    .comment-empty { color: var(--muted); }
  </style>
</section>
@endif

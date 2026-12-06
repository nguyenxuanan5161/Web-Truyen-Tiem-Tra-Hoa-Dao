/**
 * Splitter Quick Publish & Sensitive Word Auto-Fix Module
 * Cho phép chọn truyện, chỉnh sửa, tự động thêm dấu chấm (.) vào từ nhạy cảm
 * và đăng từng chương hoặc toàn bộ chương ngay tại tab "Tách truyện tự động".
 */
(function (root, factory) {
  if (typeof module === 'object' && module.exports) {
    module.exports = factory();
  } else {
    var api = factory();
    root.MuopSplitterPublisher = api;
    if (typeof root.jQuery === 'function') {
      root.jQuery(function ($) {
        api.init($, root);
      });
    }
  }
})(typeof window !== 'undefined' ? window : globalThis, function () {
  'use strict';

  function escapeRegex(str) {
    return String(str || '').replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
  }

  function escapeHtml(str) {
    return String(str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function obfuscateWord(word, delim) {
    var d = typeof delim === 'string' && delim.length ? delim : '.';
    if (!word) return '';
    return String(word)
      .normalize('NFC')
      .split(/\s+/)
      .map(function (part) {
        return Array.from(part).join(d);
      })
      .join(' ');
  }

  function getDictionary(win) {
    var w = win || (typeof window !== 'undefined' ? window : {});
    if (w.SensitiveWordModerator && Array.isArray(w.SensitiveWordModerator.dictionary) && w.SensitiveWordModerator.dictionary.length > 0) {
      return w.SensitiveWordModerator.dictionary;
    }
    if (w.muopConfig && Array.isArray(w.muopConfig.sensitiveWords) && w.muopConfig.sensitiveWords.length > 0) {
      return w.muopConfig.sensitiveWords;
    }
    return [];
  }

  function buildWordRegex(wordsList) {
    var sorted = (wordsList || [])
      .map(function (w) { return String(w || '').normalize('NFC').trim(); })
      .filter(function (w) { return w.length > 0; })
      .sort(function (a, b) { return b.length - a.length; });

    if (!sorted.length) return null;
    var pattern = sorted.map(escapeRegex).join('|');
    try {
      return {
        regex: new RegExp('(?<![\\p{L}\\p{N}])(' + pattern + ')(?![\\p{L}\\p{N}])', 'gui'),
        hasLookbehind: true
      };
    } catch (e) {
      return {
        regex: new RegExp('(^|[^a-zA-Z0-9à-ỹÀ-Ỹ])(' + pattern + ')(?=[^a-zA-Z0-9à-ỹÀ-Ỹ]|$)', 'gi'),
        hasLookbehind: false
      };
    }
  }

  function scanSensitiveText(rawText, wordsList, win) {
    var foundMap = new Map();
    if (!rawText) return { foundMap: foundMap, totalMatches: 0 };
    var text = String(rawText).normalize('NFC');
    var dict = (Array.isArray(wordsList) && wordsList.length > 0) ? wordsList : getDictionary(win);
    var built = buildWordRegex(dict);
    if (!built) return { foundMap: foundMap, totalMatches: 0 };

    var regex = built.regex;
    var totalMatches = 0;
    var match;
    while ((match = regex.exec(text)) !== null) {
      var raw = built.hasLookbehind ? match[1] : match[2];
      var lower = raw ? raw.toLowerCase().trim() : '';
      if (lower) {
        if (!foundMap.has(lower)) {
          foundMap.set(lower, { sample: raw.trim(), count: 0 });
        }
        foundMap.get(lower).count++;
        totalMatches++;
      }
      if (match.index === regex.lastIndex) regex.lastIndex++;
    }
    return { foundMap: foundMap, totalMatches: totalMatches };
  }

  function autoObfuscateText(rawText, wordsList, delim, win) {
    if (!rawText) return { text: '', replacedCount: 0 };
    var d = typeof delim === 'string' && delim.length ? delim : '.';
    var text = String(rawText).normalize('NFC');
    var dict = (Array.isArray(wordsList) && wordsList.length > 0) ? wordsList : getDictionary(win);
    var built = buildWordRegex(dict);
    if (!built) return { text: text, replacedCount: 0 };

    var replacedCount = 0;
    var result;
    if (built.hasLookbehind) {
      result = text.replace(built.regex, function (match) {
        replacedCount++;
        return obfuscateWord(match, d);
      });
    } else {
      result = text.replace(built.regex, function (full, prefix, word) {
        replacedCount++;
        return prefix + obfuscateWord(word, d);
      });
    }
    return { text: result, replacedCount: replacedCount };
  }

  function buildSensitiveConfirmHtml(uniqueWords, totalMatches, extraNote) {
    var list = Array.from(new Set((uniqueWords || []).filter(Boolean)));
    var previewItems = list.slice(0, 6).map(function (w) {
      var safeW = escapeHtml(w);
      var fixedW = escapeHtml(obfuscateWord(w, '.'));
      return '<span style="display:inline-block;background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:2px 8px;border-radius:6px;margin:2px;font-size:12.5px;"><strong>' +
        safeW + '</strong> → <strong style="color:#15803d;">' + fixedW + '</strong></span>';
    }).join('');
    var moreNote = list.length > 6
      ? '<span style="font-size:12px;color:var(--text-muted);margin-left:4px;">(+' + (list.length - 6) + ' từ khác)</span>'
      : '';
    var matchNote = totalMatches ? ' (' + totalMatches + ' vị trí)' : '';
    return 'Phát hiện <strong>' + list.length + ' từ ngữ nhạy cảm</strong>' + matchNote + ':<br>' +
      '<div style="margin:10px 0 8px;line-height:1.8;">' + previewItems + moreNote + '</div>' +
      '<span style="font-size:13.5px;">' + escapeHtml(extraNote || '') + '</span>';
  }

  function createController() {
    var $ = null;
    var win = null;
    var initialized = false;
    var isBulkRunning = false;

    function getAjaxUrl() {
      if (win && typeof win.getSafeAjaxUrl === 'function') return win.getSafeAjaxUrl();
      if (win && win.muopConfig && win.muopConfig.ajaxUrl) return win.muopConfig.ajaxUrl;
      var $bar = $('#splitterQuickPublishBar');
      return ($bar.length && $bar.attr('data-ajax-url')) || '/core/wp-admin/admin-ajax.php';
    }

    function getNonce() {
      if (win && win.muopConfig && win.muopConfig.nonce) return win.muopConfig.nonce;
      var $bar = $('#splitterQuickPublishBar');
      return ($bar.length && $bar.attr('data-nonce')) || '';
    }

    function notify(msg, type) {
      if (win && typeof win.muopAlert === 'function') {
        win.muopAlert(msg, type || 'info');
      }
    }

    function confirmDialog(html, onYes, onNo, opts) {
      if (win && typeof win.muopConfirm === 'function') {
        win.muopConfirm(html, onYes, onNo, opts || {});
      } else if (typeof onYes === 'function') {
        onYes();
      }
    }

    function getChapterNumber($card) {
      var val = parseInt($card.find('.split-chap-num-text').text(), 10);
      if (!isNaN(val) && val > 0) return val;
      var idx = parseInt($card.attr('data-index'), 10);
      return isNaN(idx) ? 1 : (idx + 1);
    }

    function getCardTitle($card) {
      var v = ($card.find('.split-chap-title-input').val() || '').trim();
      return v || ('Chương ' + getChapterNumber($card));
    }

    function getCardContent($card) {
      return ($card.find('.split-chap-textarea').val() || '').trim();
    }

    function syncChapterNumbers() {
      var startNum = Math.max(1, parseInt($('#splitterStartChapterNum').val(), 10) || 1);
      $('#splitterChaptersList .split-chapter-card').each(function (i) {
        var $card = $(this);
        var newNum = startNum + i;
        $card.find('.split-chap-num-text').text(newNum);
        var $titleInput = $card.find('.split-chap-title-input');
        var curTitle = ($titleInput.val() || '').trim();
        if (!curTitle || /^Chương\s+\d+$/i.test(curTitle)) {
          $titleInput.val('Chương ' + newNum);
        }
      });
    }

    function refreshSensitiveBadges() {
      var totalChaptersWithIssue = 0;
      var totalMatchesAll = 0;

      $('#splitterChaptersList .split-chapter-card').each(function () {
        var $card = $(this);
        var scan = scanSensitiveText(getCardTitle($card) + '\n' + getCardContent($card), null, win);
        var $badge = $card.find('.split-chap-sensitive-badge');
        var $fixBtn = $card.find('.btn-fix-split-chap-sensitive');

        if (scan.foundMap.size > 0) {
          totalChaptersWithIssue++;
          totalMatchesAll += scan.totalMatches;
          var samples = Array.from(scan.foundMap.values()).map(function (x) { return x.sample; }).slice(0, 3).join(', ');
          $badge
            .html('<i class="fa-solid fa-triangle-exclamation"></i> ' + scan.foundMap.size + ' từ nhạy cảm (' + escapeHtml(samples) + (scan.foundMap.size > 3 ? '...' : '') + ')')
            .show();
          $fixBtn.show();
        } else {
          $badge.hide();
          $fixBtn.hide();
        }
      });

      var $sumBadge = $('#splitterSensitiveSummaryBadge');
      if (totalChaptersWithIssue > 0) {
        $sumBadge
          .html('<i class="fa-solid fa-triangle-exclamation"></i> ' + totalChaptersWithIssue + ' chương có từ nhạy cảm (' + totalMatchesAll + ' vị trí)')
          .show();
      } else {
        $sumBadge.hide();
      }

      return { totalChaptersWithIssue: totalChaptersWithIssue, totalMatchesAll: totalMatchesAll };
    }

    function fixSensitiveInCard($card, wordsOverride) {
      var $titleEl = $card.find('.split-chap-title-input');
      var $contentEl = $card.find('.split-chap-textarea');
      var resT = autoObfuscateText($titleEl.val() || '', wordsOverride || null, '.', win);
      var resC = autoObfuscateText($contentEl.val() || '', wordsOverride || null, '.', win);
      $titleEl.val(resT.text);
      $contentEl.val(resC.text);
      return (resT.replacedCount || 0) + (resC.replacedCount || 0);
    }

    function publishSingleCard($card, onDone, retryCount) {
      var retries = retryCount || 0;
      if ($card.attr('data-published') === '1') {
        if (onDone) onDone(true, 'already_published');
        return;
      }

      var storyId = ($('#splitterTargetStorySelect').val() || '').trim();
      if (!storyId) {
        notify('Vui lòng chọn bộ truyện cần thêm chương ở thanh phía trên trước!', 'warning');
        $('#splitterTargetStorySelect').focus();
        if (onDone) onDone(false, 'no_story');
        return;
      }

      var chapNum = getChapterNumber($card);
      var chapTitle = getCardTitle($card);
      var chapContent = getCardContent($card);
      var isDraft = $('#splitterPublishStatus').val() === '1';
      var $btn = $card.find('.btn-publish-split-chap');

      if (!chapContent) {
        notify('Nội dung Chương ' + chapNum + ' đang trống!', 'error');
        if (onDone) onDone(false, 'empty_content');
        return;
      }

      var executeAjax = function () {
        var origHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Đang đăng...');

        $.ajax({
          url: getAjaxUrl(),
          type: 'POST',
          data: {
            action: 'muop_submit_chapter',
            is_admin_portal: '1',
            nonce: getNonce(),
            story_id: storyId,
            is_draft: isDraft ? '1' : '0',
            chapter_number: chapNum,
            chapter_title: getCardTitle($card),
            content: getCardContent($card)
          },
          success: function (res) {
            if (typeof res === 'string') {
              try { res = JSON.parse(res); } catch (e) {}
            }

            if (res && res.success) {
              $card.attr('data-published', '1');
              $btn
                .prop('disabled', true)
                .css({ background: '#0f766e', borderColor: '#0f766e', opacity: '0.9' })
                .html('<i class="fa-solid fa-circle-check"></i> Đã đăng (Ch.' + chapNum + ')');

              // Cập nhật số chương trên bảng Quản lý truyện nếu đang có trong DOM
              var $row = $('#storyRow-' + storyId);
              if ($row.length) {
                var $chapCount = $row.find('.col-story-chaps strong');
                if ($chapCount.length) {
                  $chapCount.text((parseInt($chapCount.text(), 10) || 0) + 1);
                }
              }

              if (onDone) {
                onDone(true, 'published');
              } else {
                notify('Đã đăng ' + getCardTitle($card) + ' vào truyện thành công!', 'success');
              }
              return;
            }

            // Fallback nếu server phát hiện từ nhạy cảm chưa có ở client (tối đa 1 lần thử lại để tránh vòng lặp)
            if (!isDraft && retries < 1 && res && res.data && Array.isArray(res.data.sensitive_words) && res.data.sensitive_words.length > 0) {
              $btn.prop('disabled', false).html(origHtml);
              confirmDialog(
                buildSensitiveConfirmHtml(
                  res.data.sensitive_words,
                  0,
                  'Bạn có muốn hệ thống tự động thêm dấu chấm (.) vào các từ này và đăng Chương ' + chapNum + ' luôn không?'
                ),
                function () {
                  fixSensitiveInCard($card, res.data.sensitive_words);
                  refreshSensitiveBadges();
                  publishSingleCard($card, onDone, retries + 1);
                },
                function () {
                  if (onDone) onDone(false, 'cancelled_server_sensitive');
                },
                {
                  title: 'Phát hiện từ ngữ nhạy cảm (Chương ' + chapNum + ')',
                  confirmText: 'Có, tự sửa & đăng luôn',
                  cancelText: 'Không',
                  maxWidth: '500px'
                }
              );
              return;
            }

            $btn.prop('disabled', false).html(origHtml);
            var errMsg = (res && res.data && res.data.message) ? res.data.message : 'Không thể đăng chương!';
            notify(errMsg, 'error');
            if (onDone) onDone(false, 'server_error');
          },
          error: function () {
            $btn.prop('disabled', false).html(origHtml);
            notify('Lỗi kết nối máy chủ khi đăng Chương ' + chapNum + '!', 'error');
            if (onDone) onDone(false, 'network_error');
          }
        });
      };

      // Kiểm tra từ nhạy cảm phía client trước khi xuất bản (không áp dụng cho lưu nháp)
      if (!isDraft) {
        var scan = scanSensitiveText(chapTitle + '\n' + chapContent, null, win);
        if (scan.foundMap.size > 0) {
          var words = Array.from(scan.foundMap.values()).map(function (x) { return x.sample; });
          confirmDialog(
            buildSensitiveConfirmHtml(
              words,
              scan.totalMatches,
              'Bạn có muốn hệ thống tự động thêm dấu chấm (.) vào các từ nhạy cảm và đăng Chương ' + chapNum + ' luôn không?'
            ),
            function () {
              fixSensitiveInCard($card, words);
              refreshSensitiveBadges();
              executeAjax();
            },
            function () {
              if (onDone) onDone(false, 'cancelled_sensitive');
            },
            {
              title: 'Phát hiện từ ngữ nhạy cảm (Chương ' + chapNum + ')',
              confirmText: 'Có, tự sửa & đăng luôn',
              cancelText: 'Không, để tôi tự sửa',
              maxWidth: '500px'
            }
          );
          return;
        }
      }

      executeAjax();
    }

    function fixAllSensitive(onAfterFix) {
      var allWordsSet = new Set();
      var totalMatches = 0;

      $('#splitterChaptersList .split-chapter-card').each(function () {
        var $card = $(this);
        var scan = scanSensitiveText(getCardTitle($card) + '\n' + getCardContent($card), null, win);
        if (scan.foundMap.size > 0) {
          totalMatches += scan.totalMatches;
          scan.foundMap.forEach(function (item) { allWordsSet.add(item.sample); });
        }
      });

      var words = Array.from(allWordsSet);
      if (!words.length) {
        notify('Tuyệt vời! Tất cả các chương đã tách đều an toàn, không có từ nhạy cảm.', 'success');
        if (onAfterFix) onAfterFix(0);
        return;
      }

      confirmDialog(
        buildSensitiveConfirmHtml(
          words,
          totalMatches,
          'Bạn có muốn hệ thống tự động thêm dấu chấm (.) vào toàn bộ các chương tách được luôn không?'
        ),
        function () {
          var totalFixed = 0;
          $('#splitterChaptersList .split-chapter-card').each(function () {
            totalFixed += fixSensitiveInCard($(this), words);
          });
          refreshSensitiveBadges();
          notify('Đã tự động sửa ' + totalFixed + ' vị trí từ nhạy cảm trên toàn bộ các chương!', 'success');
          if (onAfterFix) onAfterFix(totalFixed);
        },
        null,
        {
          title: 'Sửa từ nhạy cảm toàn bộ chương',
          confirmText: 'Có, tự sửa toàn bộ',
          cancelText: 'Hủy',
          maxWidth: '520px'
        }
      );
    }

    function publishAllPending(onComplete) {
      if (isBulkRunning) return;

      var storyId = ($('#splitterTargetStorySelect').val() || '').trim();
      if (!storyId) {
        notify('Vui lòng chọn bộ truyện cần thêm chương trước khi đăng tất cả!', 'warning');
        $('#splitterTargetStorySelect').focus();
        if (onComplete) onComplete({ successCount: 0, total: 0, reason: 'no_story' });
        return;
      }

      var $pendingCards = $('#splitterChaptersList .split-chapter-card').filter(function () {
        return $(this).attr('data-published') !== '1';
      });
      if (!$pendingCards.length) {
        notify('Tất cả các chương trong danh sách đã được đăng rồi!', 'info');
        if (onComplete) onComplete({ successCount: 0, total: 0, reason: 'none_pending' });
        return;
      }

      var isDraft = $('#splitterPublishStatus').val() === '1';

      var runSequential = function () {
        isBulkRunning = true;
        var $bulkBtn = $('#btnSplitterPublishAll');
        var $prog = $('#splitterBulkProgress');
        var origBulkHtml = $bulkBtn.html();
        $bulkBtn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Đang đăng...');
        $prog.show();

        var cardsArr = $pendingCards.toArray();
        var pos = 0;
        var successCount = 0;

        var next = function () {
          if (pos >= cardsArr.length) {
            isBulkRunning = false;
            $bulkBtn.prop('disabled', false).html(origBulkHtml);
            $prog.html('<i class="fa-solid fa-circle-check"></i> Hoàn tất! Đã đăng thành công ' + successCount + '/' + cardsArr.length + ' chương.');
            notify('Đã đăng thành công ' + successCount + '/' + cardsArr.length + ' chương vào truyện!', 'success');
            if (onComplete) onComplete({ successCount: successCount, total: cardsArr.length, reason: 'done' });
            return;
          }
          var $card = $(cardsArr[pos]);
          pos++;
          $prog.html('<i class="fa-solid fa-spinner fa-spin"></i> Đang đăng chương ' + pos + '/' + cardsArr.length + '...');
          publishSingleCard($card, function (ok) {
            if (ok) successCount++;
            setTimeout(next, 120);
          });
        };
        next();
      };

      if (!isDraft) {
        var allWordsSet = new Set();
        var totalMatches = 0;
        $pendingCards.each(function () {
          var $c = $(this);
          var scan = scanSensitiveText(getCardTitle($c) + '\n' + getCardContent($c), null, win);
          if (scan.foundMap.size > 0) {
            totalMatches += scan.totalMatches;
            scan.foundMap.forEach(function (item) { allWordsSet.add(item.sample); });
          }
        });

        var words = Array.from(allWordsSet);
        if (words.length > 0) {
          confirmDialog(
            buildSensitiveConfirmHtml(
              words,
              totalMatches,
              'Bạn có muốn hệ thống tự động thêm dấu chấm (.) vào toàn bộ ' + $pendingCards.length + ' chương chưa đăng rồi đăng lần lượt lên truyện luôn không?'
            ),
            function () {
              $pendingCards.each(function () {
                fixSensitiveInCard($(this), words);
              });
              refreshSensitiveBadges();
              runSequential();
            },
            function () {
              if (onComplete) onComplete({ successCount: 0, total: $pendingCards.length, reason: 'cancelled_bulk_sensitive' });
            },
            {
              title: 'Phát hiện từ nhạy cảm trước khi đăng hàng loạt',
              confirmText: 'Có, tự sửa & đăng tất cả',
              cancelText: 'Hủy',
              maxWidth: '520px'
            }
          );
          return;
        }
      }

      runSequential();
    }

    function onChaptersRendered() {
      syncChapterNumbers();
      refreshSensitiveBadges();
      $('#splitterBulkProgress').hide().text('');
    }

    function init(jQueryInstance, windowObj) {
      $ = jQueryInstance;
      win = windowObj || (typeof window !== 'undefined' ? window : {});
      if (initialized) return;
      initialized = true;

      $(document).on('input', '.split-chap-textarea, .split-chap-title-input', function () {
        refreshSensitiveBadges();
      });

      $(document).on('input change', '#splitterStartChapterNum', function () {
        syncChapterNumbers();
      });

      $(document).on('change', '#splitterTargetStorySelect', function () {
        var storyId = ($(this).val() || '').trim();
        if (!storyId) return;
        $.ajax({
          url: getAjaxUrl(),
          type: 'POST',
          data: {
            action: 'muop_get_next_chapter_number',
            story_id: storyId,
            nonce: getNonce()
          },
          success: function (res) {
            if (typeof res === 'string') {
              try { res = JSON.parse(res); } catch (e) {}
            }
            var nextChap = (res && res.data && (res.data.next_chapter_number || res.data.next_chapter)) || 1;
            $('#splitterStartChapterNum').val(nextChap);
            syncChapterNumbers();
          }
        });
      });

      $(document).on('click', '.btn-fix-split-chap-sensitive', function () {
        var $card = $(this).closest('.split-chapter-card');
        var scan = scanSensitiveText(getCardTitle($card) + '\n' + getCardContent($card), null, win);
        if (scan.foundMap.size === 0) {
          notify('Chương này không có từ ngữ nhạy cảm nào!', 'success');
          return;
        }
        var words = Array.from(scan.foundMap.values()).map(function (x) { return x.sample; });
        confirmDialog(
          buildSensitiveConfirmHtml(
            words,
            scan.totalMatches,
            'Bạn có muốn tự động thêm dấu chấm (.) vào giữa các chữ cái của các từ này trong chương này không?'
          ),
          function () {
            var fixed = fixSensitiveInCard($card, words);
            refreshSensitiveBadges();
            notify('Đã tự động sửa ' + fixed + ' vị trí từ nhạy cảm!', 'success');
          },
          null,
          { title: 'Tự động sửa từ nhạy cảm', confirmText: 'Có, tự sửa luôn', cancelText: 'Hủy', maxWidth: '500px' }
        );
      });

      $(document).on('click', '#btnSplitterFixAllSensitive', function () {
        fixAllSensitive();
      });

      $(document).on('click', '.btn-publish-split-chap', function () {
        var $card = $(this).closest('.split-chapter-card');
        publishSingleCard($card);
      });

      $(document).on('click', '#btnSplitterPublishAll', function () {
        publishAllPending();
      });
    }

    return {
      init: init,
      onChaptersRendered: onChaptersRendered,
      syncChapterNumbers: syncChapterNumbers,
      refreshSensitiveBadges: refreshSensitiveBadges,
      fixSensitiveInCard: fixSensitiveInCard,
      publishSingleCard: publishSingleCard,
      fixAllSensitive: fixAllSensitive,
      publishAllPending: publishAllPending,
      // Export pure helpers for unit testing
      escapeRegex: escapeRegex,
      escapeHtml: escapeHtml,
      obfuscateWord: obfuscateWord,
      scanSensitiveText: scanSensitiveText,
      autoObfuscateText: autoObfuscateText,
      buildSensitiveConfirmHtml: buildSensitiveConfirmHtml
    };
  }

  return createController();
});

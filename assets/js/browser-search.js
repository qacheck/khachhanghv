jQuery(function ($) {
    let currentIndex = -1;
    let results = [];

    const $content = $('#site-content');

    function updateCounter() {
        $('#count').text(results.length);
    }

    function scrollToResult(index) {
        if (!results[index]) return;

        let top = 120+$('#wpadminbar').height()+$('#site-header').height();
        
        if($('.client-heading').length>0) {
            top += $('.client-heading').height();
        }

        $('html, body').stop().animate({
            scrollTop: $(results[index]).offset().top - top
        }, 250);
    }

    function doSearch(inp) {
        const keyword = $(inp).val().trim();

        currentIndex = -1;
        results = [];

        // Xóa highlight cũ (NHANH)
        $content.unmark({
            done: function () {
                if (!keyword) {
                    updateCounter();
                    return;
                }

                // Highlight mới
                $content.mark(keyword, {
                    separateWordSearch: false, // giống Ctrl+F
                    diacritics: true,          // tìm tiếng Việt có dấu
                    accuracy: "partially",     // khớp gần đúng
                    exclude: ['script', 'style', 'code', 'pre'],
                    done: function () {
                        results = $content.find('mark');
                        updateCounter();

                        if (results.length) {
                            currentIndex = 0;
                            $(results).removeClass('active');
                            $(results[0]).addClass('active');
                            scrollToResult(0);
                        }
                    }
                });
            }
        });
    };

    let timer;
    $('#searchInput').on('input', function () {
        clearTimeout(timer);
        const el = this;
        timer = setTimeout(() => {
            doSearch(el);
        }, 500);
    });

    $('#btnNext').on('click', function () {
        if (!results.length) return;

        currentIndex = (currentIndex + 1) % results.length;
        $(results).removeClass('active');
        $(results[currentIndex]).addClass('active');
        scrollToResult(currentIndex);
    });

    $('#btnPrev').on('click', function () {
        if (!results.length) return;

        currentIndex = (currentIndex - 1 + results.length) % results.length;
        $(results).removeClass('active');
        $(results[currentIndex]).addClass('active');
        scrollToResult(currentIndex);
    });

    $(document).on('keydown', function (e) {
        if (e.ctrlKey && e.key === 'f') {
            e.preventDefault();
            $('#searchInput').focus();
        }
    });

});

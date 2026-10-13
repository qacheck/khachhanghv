(function($){

    $.fn.numberFormat = function(options) {
        let settings = $.extend({
            decimals: 0,            // số chữ số thập phân
            thousand: ',',          // dấu phân cách phần nghìn
            decimal: '.'            // dấu thập phân
        }, options);

        function formatNumber(value) {
            if (value === "") return "";
            value = value.replace(/[^\d.-]/g, ""); // bỏ ký tự không phải số

            let parts = value.split('.');
            let intPart = parts[0];
            let decimalPart = parts[1] ? parts[1].substring(0, settings.decimals) : "";

            intPart = intPart.replace(/\B(?=(\d{3})+(?!\d))/g, settings.thousand);

            return decimalPart ? intPart + settings.decimal + decimalPart : intPart;
        }

        return this.each(function() {
            let input = $(this);

            if(input.val()!='') input.val(formatNumber(input.val()));

            input.on("input", function() {
                let pos = this.selectionStart; // lưu vị trí con trỏ
                let oldLength = this.value.length;

                this.value = formatNumber(this.value);

                let newLength = this.value.length;
                this.selectionEnd = pos + (newLength - oldLength);
            });
        });
    };

})(jQuery);

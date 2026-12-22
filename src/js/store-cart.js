const placeCouponNotice = () => {
    const coupon = document.querySelector(".store-cart-content .coupon");

    if (!coupon) {
        return;
    }

    const couponError = [...document.querySelectorAll(".store-cart-content .woocommerce-error")].find(
        (notice) => /kod|kupon/i.test(notice.textContent || ""),
    );

    if (couponError) {
        const notice = document.createElement("div");
        notice.className = "store-coupon-notice";
        notice.textContent = couponError.textContent.trim();
        couponError.remove();
        coupon.append(notice);
    }
};

const nativeFocus = HTMLElement.prototype.focus;
HTMLElement.prototype.focus = function (options) {
    if ("coupon_code" === this.id) {
        return nativeFocus.call(this, { ...(options || {}), preventScroll: true });
    }

    return nativeFocus.call(this, options);
};

const removeCouponAlertRole = () => {
    document.querySelectorAll(".coupon-error-notice[role='alert']").forEach((notice) => {
        notice.removeAttribute("role");
    });
};

if (window.jQuery) {
    window.jQuery(document.body).on("updated_wc_div", () => {
        removeCouponAlertRole();
        window.setTimeout(removeCouponAlertRole, 0);
    });
}

if ("loading" === document.readyState) {
    document.addEventListener("DOMContentLoaded", placeCouponNotice);
} else {
    placeCouponNotice();
}

document.addEventListener("click", (event) => {
    if (!event.target.closest('.store-cart-content button[name="apply_coupon"]')) {
        return;
    }

    const scrollPosition = window.scrollY;
    const restoreScroll = () => window.scrollTo({ top: scrollPosition, left: 0, behavior: "instant" });

    requestAnimationFrame(restoreScroll);
    window.setTimeout(restoreScroll, 50);
    window.setTimeout(restoreScroll, 250);
}, true);

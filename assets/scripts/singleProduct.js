var thumbsContainer = document.querySelector(".mySwiper");
var mainContainer = document.querySelector(".mySwiper2");
var counterEl = document.querySelector(".product__slider-counter");
var swiperThumbs = null;

function updateSliderCounter(swiper) {
    if (!counterEl || !swiper) {
        return;
    }

    var current = String(swiper.realIndex + 1).padStart(2, "0");
    var total = String(swiper.slides.length).padStart(2, "0");
    counterEl.textContent = current + "/" + total;
}

if (thumbsContainer) {
    swiperThumbs = new Swiper(thumbsContainer, {
        spaceBetween: 10,
        slidesPerView: 8,
        freeMode: true,
        watchSlidesProgress: true,
    });
}

if (mainContainer) {
    var swiper2 = new Swiper(mainContainer, {
        spaceBetween: 10,
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        thumbs: swiperThumbs ? { swiper: swiperThumbs } : undefined,
        on: {
            init: function () {
                updateSliderCounter(this);
            },
            slideChange: function () {
                updateSliderCounter(this);
            },
        },
    });
}

document.addEventListener('DOMContentLoaded', function () {
    // Инициализация Fancybox для галереи товара
    if (window.Fancybox && typeof Fancybox.bind === 'function') {
        Fancybox.bind('[data-fancybox="product-gallery"]', {});
    }

    var onAttributeChange = function () {};

    // Кастомный раскрывающийся список атрибутов
    var dropdowns = document.querySelectorAll('.product__attribute-dropdown');
    var wrapBySelectId = {};
    dropdowns.forEach(function (wrap) {
        var selectId = wrap.getAttribute('data-attribute-select');
        var trigger = wrap.querySelector('.product__attribute-trigger');
        var triggerText = wrap.querySelector('.product__attribute-trigger-text');
        var list = wrap.querySelector('.product__attribute-list');
        var select = document.getElementById(selectId);
        if (!trigger || !list || !select) return;

        var selectName = select.getAttribute('name');
        if (selectName) {
            wrapBySelectId[selectName] = wrap;
        }

        function open() {
            list.hidden = false;
            trigger.setAttribute('aria-expanded', 'true');
            wrap.classList.add('product__attribute-dropdown--open');
        }
        function close() {
            list.hidden = true;
            trigger.setAttribute('aria-expanded', 'false');
            wrap.classList.remove('product__attribute-dropdown--open');
        }
        function choose(optionEl) {
            // Запрещаем выбор несовместимых значений, если они отмечены JS-ом
            if (optionEl.classList.contains('product__attribute-option--disabled')) {
                close();
                return;
            }

            var value = optionEl.getAttribute('data-value');
            var text = optionEl.textContent.trim();
            triggerText.textContent = text;
            select.value = value;
            list.querySelectorAll('.product__attribute-option').forEach(function (o) {
                o.classList.remove('product__attribute-option--selected');
                o.setAttribute('aria-selected', 'false');
            });
            optionEl.classList.add('product__attribute-option--selected');
            optionEl.setAttribute('aria-selected', 'true');
            close();
            var ev = new Event('change', { bubbles: true });
            select.dispatchEvent(ev);
            onAttributeChange();
        }

        trigger.addEventListener('click', function (e) {
            e.preventDefault();
            if (list.hidden) open(); else close();
        });
        list.querySelectorAll('.product__attribute-option').forEach(function (optionEl) {
            optionEl.addEventListener('click', function (e) {
                e.preventDefault();
                choose(optionEl);
            });
        });
        document.addEventListener('click', function (e) {
            if (wrap.contains(e.target)) return;
            close();
        });
    });

    var productHeader = document.querySelector('.product__header');
    if (!productHeader) {
        return;
    }

    var variationsData = window.kaokakaoProductVariations || null;
    var variationsPricing;
    var variationsDescriptionBase = '';

    if (variationsData && Array.isArray(variationsData.pricing)) {
        variationsPricing = variationsData.pricing;
        if (typeof variationsData.description_base === 'string') {
            variationsDescriptionBase = variationsData.description_base;
        }
    } else {
        var variationsDataEl = document.getElementById('product-variations-data');
        if (variationsDataEl && variationsDataEl.textContent) {
            try {
                variationsData = JSON.parse(variationsDataEl.textContent.trim());
                if (variationsData && Array.isArray(variationsData.pricing)) {
                    variationsPricing = variationsData.pricing;
                    if (typeof variationsData.description_base === 'string') {
                        variationsDescriptionBase = variationsData.description_base;
                    }
                }
            } catch (e) {
                variationsData = null;
            }
        }
    }

    if (!variationsPricing) {
        return;
    }

    if (!Array.isArray(variationsPricing) || !variationsPricing.length) {
        return;
    }

    var productContent = document.querySelector('.product__content');
    if (!productContent) {
        return;
    }

    var selects = productContent.querySelectorAll('.product__attribute-select');
    if (!selects.length) {
        return;
    }

    var descriptionEl = document.querySelector('.product__desc-content');

    var priceWrap = productHeader.querySelector('[data-product-price-wrap]') || productHeader.querySelector('.product__price');
    var newPriceEl = priceWrap ? priceWrap.querySelector('[data-product-price="new"]') : null;
    var oldPriceEl = priceWrap ? priceWrap.querySelector('[data-product-price="old"]') : null;

    var variationsById = {};
    variationsPricing.forEach(function (item) {
        if (item && item.variation_id) {
            variationsById[String(item.variation_id)] = item;
        }
    });

    var initialDescription = descriptionEl ? descriptionEl.innerHTML : '';

    var attributeNames = [];
    selects.forEach(function (select) {
        attributeNames.push(select.getAttribute('name')); // attribute_pa_size
    });

    var canonicalOptionValue = {};

    function buildCanonicalMaps() {
        attributeNames.forEach(function (attrName) {
            canonicalOptionValue[attrName] = {};
            var map = canonicalOptionValue[attrName];
            var select = null;

            for (var s = 0; s < selects.length; s++) {
                if (selects[s].getAttribute('name') === attrName) {
                    select = selects[s];
                    break;
                }
            }

            if (!select) {
                return;
            }

            Array.prototype.forEach.call(select.options, function (opt) {
                var value = opt.value;
                var label = opt.textContent.trim();
                if (!value) {
                    return;
                }
                map[value] = value;
                if (label) {
                    map[label] = value;
                }
            });

            variationsPricing.forEach(function (variation) {
                var raw = variation.attributes && variation.attributes[attrName];
                if (!raw) {
                    return;
                }

                if (map[raw]) {
                    return;
                }

                Array.prototype.forEach.call(select.options, function (opt) {
                    if (opt.textContent.trim() === raw) {
                        map[raw] = opt.value;
                    }
                });

                if (!map[raw]) {
                    map[raw] = raw;
                }
            });
        });
    }

    function toCanonical(attrName, value) {
        if (!value) {
            return value;
        }
        var map = canonicalOptionValue[attrName];
        if (map && Object.prototype.hasOwnProperty.call(map, value)) {
            return map[value];
        }
        return value;
    }

    function attrValuesEqual(attrName, selectedVal, variationVal) {
        return toCanonical(attrName, selectedVal) === toCanonical(attrName, variationVal);
    }

    buildCanonicalMaps();

    // Индексация вариаций для быстрого определения совместимых значений
    // Для каждого атрибута: по ключу "все остальные выбранные значения" -> множество допустимых значений этого атрибута.
    var availabilityIndex = {};
    attributeNames.forEach(function (attributeName) {
        availabilityIndex[attributeName] = new Map();
    });

    function getOthersKey(attributesMap, excludeAttributeName) {
        var parts = [];
        for (var i = 0; i < attributeNames.length; i++) {
            var name = attributeNames[i];
            if (name === excludeAttributeName) continue;
            var part = attributesMap && attributesMap[name] ? attributesMap[name] : '';
            parts.push(toCanonical(name, part));
        }
        return parts.join('|');
    }

    variationsPricing.forEach(function (variation) {
        var attrs = variation.attributes || {};
        attributeNames.forEach(function (attributeName) {
            var valueA = attrs[attributeName];
            if (!valueA) return;
            valueA = toCanonical(attributeName, valueA);

            var keyOthers = getOthersKey(attrs, attributeName);
            var map = availabilityIndex[attributeName];
            var set = map.get(keyOthers);
            if (!set) {
                set = new Set();
                map.set(keyOthers, set);
            }
            set.add(valueA);
        });
    });

    function updateOptionsAvailability(currentAttributes) {
        if (!currentAttributes || !attributeNames.length) return;

        attributeNames.forEach(function (attributeName) {
            var wrap = wrapBySelectId[attributeName];
            if (!wrap) return;

            var optionEls = wrap.querySelectorAll('.product__attribute-option');
            if (!optionEls || !optionEls.length) return;

            var keyOthers = getOthersKey(currentAttributes, attributeName);
            var allowedSet = availabilityIndex[attributeName] ? availabilityIndex[attributeName].get(keyOthers) : null;

            // Если комбинация невалидна (нет совпадений), не будем отключать UI полностью.
            if (!allowedSet || allowedSet.size === 0) {
                optionEls.forEach(function (optionEl) {
                    optionEl.classList.remove('product__attribute-option--disabled');
                    optionEl.removeAttribute('aria-disabled');
                });
                return;
            }

            optionEls.forEach(function (optionEl) {
                var optionValue = toCanonical(attributeName, optionEl.getAttribute('data-value'));
                var enabled = allowedSet.has(optionValue);

                if (enabled) {
                    optionEl.classList.remove('product__attribute-option--disabled');
                    optionEl.removeAttribute('aria-disabled');
                } else {
                    optionEl.classList.add('product__attribute-option--disabled');
                    optionEl.setAttribute('aria-disabled', 'true');
                }
            });
        });
    }

    function getCurrentAttributes() {
        var current = {};

        selects.forEach(function (select) {
            var name = select.getAttribute('name'); // attribute_pa_size
            var value = select.value;
            var wrap = name ? wrapBySelectId[name] : null;

            if (wrap) {
                var selectedEl = wrap.querySelector('.product__attribute-option--selected');
                if (selectedEl) {
                    value = selectedEl.getAttribute('data-value') || value;
                }
            }

            if (name && value) {
                current[name] = value;
            }
        });

        return current;
    }

    function variationAttrMatches(variation, attrKey, attrValue, currentAttributes) {
        if (attrValuesEqual(attrKey, currentAttributes[attrKey], attrValue)) {
            return true;
        }

        for (var i = 0; i < attributeNames.length; i++) {
            var selectKey = attributeNames[i];
            if (attrValuesEqual(attrKey, currentAttributes[selectKey], attrValue)) {
                return true;
            }
        }

        return false;
    }

    function findMatchingVariation(currentAttributes) {
        return variationsPricing.find(function (variation) {
            var attributes = variation.attributes || {};
            var definedKeys = Object.keys(attributes).filter(function (key) {
                var value = attributes[key];
                return value !== '' && value !== null && typeof value !== 'undefined';
            });

            if (!definedKeys.length) {
                return false;
            }

            for (var i = 0; i < definedKeys.length; i++) {
                var key = definedKeys[i];
                if (!variationAttrMatches(variation, key, attributes[key], currentAttributes)) {
                    return false;
                }
            }

            for (var j = 0; j < attributeNames.length; j++) {
                var attrName = attributeNames[j];
                if (!currentAttributes[attrName]) {
                    return false;
                }
            }

            return true;
        });
    }

    function resolveVariationFromSelection(currentAttributes) {
        var variationId = null;

        attributeNames.forEach(function (attrName) {
            var wrap = wrapBySelectId[attrName];
            if (!wrap || variationId) {
                return;
            }

            var selectedEl = wrap.querySelector('.product__attribute-option--selected');
            if (!selectedEl) {
                return;
            }

            var id = selectedEl.getAttribute('data-variation-id');
            if (id) {
                variationId = id;
            }
        });

        if (variationId && variationsById[variationId]) {
            return variationsById[variationId];
        }

        return findMatchingVariation(currentAttributes);
    }

    function formatPriceAmount(amount) {
        if (amount === null || amount === undefined || isNaN(Number(amount))) {
            return '';
        }

        var decimals = 2;
        if (variationsData && typeof variationsData.price_decimals === 'number') {
            decimals = variationsData.price_decimals;
        }

        return Number(amount).toFixed(decimals);
    }

    function renderProductPrice(amount, oldAmount) {
        if (!newPriceEl || amount === null || amount === undefined || isNaN(Number(amount))) {
            return;
        }

        var prefix = variationsData && variationsData.is_variable ? 'от ' : '';
        var valueEl = newPriceEl.querySelector('[data-product-price-value]');
        var formatted = formatPriceAmount(amount);

        if (valueEl) {
            newPriceEl.innerHTML = prefix + '<span data-product-price-value>' + formatted + '</span> ₽';
        } else {
            newPriceEl.innerHTML = prefix + '<span data-product-price-value>' + formatted + '</span> ₽';
        }

        if (oldPriceEl) {
            if (oldAmount && Number(oldAmount) > 0 && Number(oldAmount) > Number(amount)) {
                oldPriceEl.style.display = '';
                oldPriceEl.textContent = formatPriceAmount(oldAmount) + ' ₽';
            } else {
                oldPriceEl.style.display = 'none';
                oldPriceEl.textContent = '';
            }
        }
    }

    function applyVariationPrice(variation) {
        if (!variation) {
            return;
        }

        if (typeof variation.price_new === 'number') {
            renderProductPrice(variation.price_new, variation.price_old);
            return;
        }

        if (newPriceEl && variation.price_new_html) {
            newPriceEl.innerHTML = variation.price_new_html;
        }

        if (oldPriceEl) {
            if (variation.price_old_html) {
                oldPriceEl.style.display = '';
                oldPriceEl.innerHTML = variation.price_old_html;
            } else {
                oldPriceEl.style.display = 'none';
                oldPriceEl.innerHTML = '';
            }
        }
    }

    function updatePriceFromSelection() {
        var currentAttributes = getCurrentAttributes();

        // Перед подсчетом цены обновляем совместимость значений
        updateOptionsAvailability(currentAttributes);

        // Обновляем цену только когда выбраны все атрибуты
        if (Object.keys(currentAttributes).length !== selects.length) {
            return;
        }

        var variation = resolveVariationFromSelection(currentAttributes);

        if (!variation) {
            return;
        }

        applyVariationPrice(variation);

        if (descriptionEl) {
            // Если у конкретной вариации описание не задано, показываем базовое (описание переменного товара)
            var nextDesc = variation.description_html;
            if (typeof nextDesc === 'string' && nextDesc.trim().length > 0) {
                descriptionEl.innerHTML = nextDesc;
            } else if (typeof variationsDescriptionBase === 'string' && variationsDescriptionBase.trim().length > 0) {
                descriptionEl.innerHTML = variationsDescriptionBase;
            } else {
                descriptionEl.innerHTML = initialDescription;
            }
        }
    }

    onAttributeChange = updatePriceFromSelection;

    selects.forEach(function (select) {
        select.addEventListener('change', updatePriceFromSelection);
    });

    // Инициализация цены по умолчанию на основе уже выбранных значений
    updatePriceFromSelection();
});
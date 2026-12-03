
<dialog id="miDialogoPropina" class="j2-dialog j2-dialog--xl j2-dialog--split" aria-labelledby="j2TipTitle" aria-describedby="j2TipDescription">

    <form id="formPropina" class="j2-dialog__layout">
        <!-- ==================================
             ASIDE
        =================================== -->
        <div class="j2-dialog__aside" data-tone="success">
            <div class="j2-dialog__illustration" aria-hidden="true">
                <img src="/build/img/restaurant/tip-jar.svg" alt="">
            </div>
            <div class="flex flex-col gap-j2-2">
                <h2 id="j2TipTitle" class="j2-dialog__title"> Ajustar propina</h2>
                <p id="j2TipDescription" class="j2-dialog__description">Ajusta el valor de la propina para esta cuenta.</p>
            </div>
        </div>

        <!-- ==================================
             MAIN
        =================================== -->
        <div class="j2-dialog__main">
            <!-- Header -->
            <header class="flex items-center px-6 pt-4">
                <div class="j2-dialog__heading">
                    <p id="propinaCuentaDetalle" class="j2-field__label">Mesa 04 · Cuenta #00125</p>
                </div>
                <button type="button"  class="j2-dialog__close" data-tip-close aria-label="Cerrar">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
            </header>


            <!-- Body -->
            <div class="j2-dialog__body">
                <div class="flex flex-col gap-4">
                    <!-- Subtotal + Current tip + Mode -->
                    <div class="flex flex-wrap items-center gap-4">
                        <div class="flex flex-1  items-center gap-4 min-w-0">
                            <!-- Subtotal -->
                            <dl class="j2-stat flex-1">
                                <dt class="j2-stat__label">Subtotal</dt>
                                <dd id="propinaSubtotal" class="j2-stat__value">$0</dd>
                            </dl>

                            <div class="self-stretch w-px bg-[var(--j2-color-border)]" aria-hidden="true"></div>
                            <!-- Current tip -->
                            <dl class="j2-stat flex-1">
                                <dt class="j2-stat__label">Propina actual</dt>
                                <dd id="propinaActual" class="j2-stat__value">$0</dd>
                            </dl>
                        </div>

                        <!-- Segmented Control -->
                        <div class="j2-segmented !min-w-96" role="radiogroup" aria-label="Tipo de propina">
                            <!-- Value -->
                            <label class="j2-segmented__option">
                                <input type="radio" name="tipoPropina" value="valor" class="j2-segmented__input">
                                <span class="j2-segmented__text gap-2">
                                    <i class="fa-solid fa-dollar-sign j2-segmented__icon j2-segmented__icon--always" aria-hidden="true"></i>
                                    Valor
                                </span>
                            </label>
                            <!-- Percentage -->
                            <label class="j2-segmented__option">
                                <input type="radio" name="tipoPropina" value="porcentaje" class="j2-segmented__input" checked>
                                <span class="j2-segmented__text gap-2">
                                    <i class="fa-solid fa-percent j2-segmented__icon j2-segmented__icon--always" aria-hidden="true"></i>
                                    Porcentaje
                                </span>
                            </label>
                        </div>
                    </div>

                    <!-- Tip editor -->
                    <div class="flex flex-col gap-4">
                        <!-- Percentage presets -->
                        <div id="propinaPresets" class="grid grid-cols-5 gap-4" role="group" aria-label="Porcentajes sugeridos">
                            <?php foreach ([5, 10, 15, 20, 30] as $porcentaje): ?>
                                <button
                                    type="button"
                                    class="j2-btn j2-btn--secondary j2-btn--selectable j2-btn--xs j2-btn--rounded-lg min-w-0 !px-0"
                                    data-tip-preset="<?= $porcentaje ?>"
                                    aria-pressed="false"
                                >
                                    <?= $porcentaje ?>%
                                </button>
                            <?php endforeach; ?>
                        </div>

                        <!-- Tip input -->
                        <div class="">
                            <div class="j2-field__control">
                                <i class="fa-solid fa-percent j2-field__icon" aria-hidden="true"></i>
                                <input
                                    id="inputPropina"
                                    name="propina"
                                    type="number"
                                    class="j2-input j2-input--sm"
                                    data-font-size="body"
                                    data-font-weight="bold"
                                    data-text-tone="primary"
                                    min="0"
                                    step="0.01"
                                    inputmode="decimal"
                                    aria-describedby="mensajePropina"
                                    required
                                >
                            </div>

                            <div id="mensajePropina" class="j2-field__error" aria-live="polite"></div>
                        </div>
                    </div>

                    <!-- ==================================
                         SUMMARY BAR
                    =================================== -->
                    <div class="j2-summary-bar j2-summary-bar--divided !py-3" data-tone="success">
                        <div class="j2-summary-bar__content" aria-live="polite">
                            <i class="fa-solid fa-circle-check j2-summary-bar__icon" aria-hidden="true"></i>
                            <span class="j2-summary-bar__label">Nuevo total:</span>
                            <strong id="propinaNuevoTotal" class="j2-summary-bar__value">$0</strong>
                        </div>

                        <div class="j2-summary-bar__actions">
                            <button id="btnQuitarPropina" type="button" class="j2-btn j2-btn--ghost j2-btn--xs">
                                <i class="fa-solid fa-trash-can j2-btn__icon" aria-hidden="true"></i>
                                Quitar propina
                            </button>
                        </div>
                    </div>

                </div>

            </div>


            <!-- ==================================
                 FOOTER
            =================================== -->
            <footer class="grid grid-cols-2 gap-4 px-8 pb-6">
                <button type="button" class="j2-btn j2-btn--secondary j2-btn--sm j2-btn--rounded-xl">
                    Cancelar
                </button>
                <button id="btnGuardarPropina" type="submit" class="j2-btn j2-btn--sm j2-btn--rounded-xl">
                    <i class="fa-solid fa-floppy-disk j2-btn__icon" aria-hidden="true"></i>
                    Guardar cambios
                </button>
            </footer>

        </div>
    </form>

</dialog>
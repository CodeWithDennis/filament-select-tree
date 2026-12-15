import Treeselect from 'treeselectjs'

export default function selectTree({
    state,
    name,
    options,
    searchable,
    showCount,
    placeholder,
    rtl,
    disabledBranchNode = true,
    disabled = false,
    isSingleSelect = true,
    showTags = true,
    tagsCountText = 'elements selected',
    clearable = true,
    isIndependentNodes = true,
    alwaysOpen = false,
    staticList = false,
    emptyText,
    expandSelected = true,
    grouped = true,
    isGroupedValue = false,
    openLevel = 0,
    direction = 'auto'
}) {
    return {
        state,

        /** @type Treeselect */
        tree: null,

        formatState: function (state) {
            if (isSingleSelect && Array.isArray(state)) {
                state = state[0]
            }
            if (!isSingleSelect && !Array.isArray(state)) {
                state = [state]
            }
            if (Array.isArray(state)) {
                return (state ?? []).map((item) => item?.toString())
            }

            return state?.toString()
        },


        init() {
            // treeselectjs removes a tag's value on any mousedown on the tag,
            // so a single value that may not be cleared is shown as plain
            // text instead of a removable tag.
            const showValueAsTags = showTags && (clearable || !isSingleSelect);

            this.tree = new Treeselect({
                id: `tree-${name}-id`,
                ariaLabel: `tree-${name}-label`,
                parentHtmlContainer: this.$refs.tree,
                value: this.formatState(this.state),
                options,
                searchable,
                showCount,
                placeholder,
                disabledBranchNode,
                disabled,
                isSingleSelect,
                showTags: showValueAsTags,
                tagsCountText,
                clearable,
                isIndependentNodes,
                alwaysOpen,
                staticList,
                emptyText,
                expandSelected,
                grouped,
                isGroupedValue,
                openLevel,
                direction,
                rtl
            });

            this.tree.srcElement.addEventListener('input', (e) => {
                this.state = e.detail;
            });

            if (!clearable && (isSingleSelect || !showValueAsTags)) {
                // treeselectjs clears the selection on Backspace (when the
                // search box is empty) even when clearable is false, which
                // only hides the clear button. Intercept the key in the
                // capture phase so a non-clearable field cannot be emptied
                // from the keyboard. Backspace while searching still works.
                // Multi-select with visible tags is left alone: there
                // Backspace removes only the last tag, just like its × does.
                this.$refs.tree.addEventListener('keydown', (e) => {
                    if (
                        e.key === 'Backspace'
                        && e.target.matches('.treeselect-input__edit')
                        && !e.target.value
                    ) {
                        e.preventDefault();
                        e.stopPropagation();
                    }
                }, true);
            }
        }
    }
}

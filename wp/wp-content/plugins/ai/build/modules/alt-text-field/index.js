// \0rolldown/runtime.js
var __create = Object.create;
var __defProp = Object.defineProperty;
var __getOwnPropDesc = Object.getOwnPropertyDescriptor;
var __getOwnPropNames = Object.getOwnPropertyNames;
var __getProtoOf = Object.getPrototypeOf;
var __hasOwnProp = Object.prototype.hasOwnProperty;
var __commonJSMin = (cb, mod) => () => (mod || (cb((mod = { exports: {} }).exports, mod, mod.exports), cb = null), mod.exports);
var __copyProps = (to, from, except, desc) => {
	if (from && typeof from === "object" || typeof from === "function") {
		for (let key of __getOwnPropNames(from)) {
			if (!__hasOwnProp.call(to, key) && key !== except) {
				desc = __getOwnPropDesc(from, key);
				__defProp(to, key, {
					get: desc && desc.get && !desc.configurable ? desc.get : () => from[key],
					enumerable: !desc || desc.enumerable
				});
			}
		}
	}
	return to;
};
var __toESM = (mod, isNodeMode, target) => (target = mod != null ? __create(__getProtoOf(mod)) : {}, __copyProps(isNodeMode || !mod || !mod.__esModule || !__hasOwnProp.call(mod, "default") ? __defProp(target, "default", {
	value: mod,
	enumerable: true
}) : target, mod));

// \0wp-global:@wordpress/components
var require_components = /* @__PURE__ */ __commonJSMin(((exports, module) => {
	module.exports = window.wp.components;
}));

// \0wp-global:@wordpress/element
var require_element = /* @__PURE__ */ __commonJSMin(((exports, module) => {
	module.exports = window.wp.element;
}));

// \0wp-global:@wordpress/primitives
var require_primitives = /* @__PURE__ */ __commonJSMin(((exports, module) => {
	module.exports = window.wp.primitives;
}));

// \0wp-global:react/jsx-runtime
var require_jsx_runtime = /* @__PURE__ */ __commonJSMin(((exports, module) => {
	module.exports = window.ReactJSXRuntime;
}));

// node_modules/@wordpress/icons/build-module/library/update.mjs
var import_primitives = require_primitives();
var import_jsx_runtime = require_jsx_runtime();
var update_default = /* @__PURE__ */ (0, import_jsx_runtime.jsx)(import_primitives.SVG, {
	xmlns: "http://www.w3.org/2000/svg",
	viewBox: "0 0 24 24",
	style: { fill: "none" },
	stroke: "currentColor",
	strokeWidth: "1.5",
	children: /* @__PURE__ */ (0, import_jsx_runtime.jsx)(import_primitives.Path, { d: "M12 5.5L17.7929 11.2929C18.1834 11.6834 18.1834 12.3166 17.7929 12.7071L16 14.5M16 5.5H12V9.5M12 18.5L6.20711 12.7071C5.81658 12.3166 5.81658 11.6834 6.20711 11.2929L8 9.5M8 18.5H12V14.5" })
});

// \0wp-global:@wordpress/i18n
var require_i18n = /* @__PURE__ */ __commonJSMin(((exports, module) => {
	module.exports = window.wp.i18n;
}));

// \0wp-global:@wordpress/block-editor
var require_block_editor = /* @__PURE__ */ __commonJSMin(((exports, module) => {
	module.exports = window.wp.blockEditor;
}));

// \0wp-global:@wordpress/data
var require_data = /* @__PURE__ */ __commonJSMin(((exports, module) => {
	module.exports = window.wp.data;
}));

// \0wp-global:@wordpress/notices
var require_notices = /* @__PURE__ */ __commonJSMin(((exports, module) => {
	module.exports = window.wp.notices;
}));

// \0wp-global:@wordpress/editor
var require_editor = /* @__PURE__ */ __commonJSMin(((exports, module) => {
	module.exports = window.wp.editor;
}));

// \0wp-global:@wordpress/blocks
var require_blocks = /* @__PURE__ */ __commonJSMin(((exports, module) => {
	module.exports = window.wp.blocks;
}));

// \0wp-global:@wordpress/api-fetch
var require_api_fetch = /* @__PURE__ */ __commonJSMin(((exports, module) => {
	module.exports = window.wp.apiFetch;
}));

// \0wp-global:@wordpress/url
var require_url = /* @__PURE__ */ __commonJSMin(((exports, module) => {
	module.exports = window.wp.url;
}));

// src/utils/run-ability.ts
var import_components = require_components();
var import_element = require_element();
var import_i18n = require_i18n();
var import_block_editor = require_block_editor();
var import_data = require_data();
var import_notices = require_notices();
var import_editor = require_editor();
var import_blocks = require_blocks();
var import_api_fetch = /* @__PURE__ */ __toESM(require_api_fetch());
var import_url = require_url();
let hasShownFallbackNotice = false;
const importAbilitiesModule = async () => {
	try {
		const { ready } = await import(
			/* webpackIgnore: true */
			"@wordpress/core-abilities"
);
		await ready;
		return await import(
			/* webpackIgnore: true */
			"@wordpress/abilities"
);
	} catch {
		return null;
	}
};
const logFallbackWarning = () => {
	if (hasShownFallbackNotice) return;
	console.warn("[AI] Client ability execution is unavailable. Falling back to REST.");
	hasShownFallbackNotice = true;
};
const shouldFallbackToRest = (error) => {
	if (!error || typeof error !== "object") return false;
	const message = "message" in error && typeof error.message === "string" ? error.message : "";
	const code = "code" in error && typeof error.code === "string" ? error.code : "";
	return code === "ability_not_found" || message.includes("Ability not found") || message.includes("missing callback") || code === "ability_invalid_input";
};
const buildFetchOptions = (ability, input, method) => {
	if (method === "GET" || method === "DELETE") return {
		path: input === void 0 || input === null ? `/wp-abilities/v1/abilities/${ability}/run` : (0, import_url.addQueryArgs)(`/wp-abilities/v1/abilities/${ability}/run`, { input }),
		method
	};
	const options = {
		path: `/wp-abilities/v1/abilities/${ability}/run`,
		method: "POST"
	};
	if (input !== void 0) options.data = { input };
	return options;
};
async function runAbility(ability, input, options) {
	try {
		const abilitiesModule = await importAbilitiesModule();
		if (typeof abilitiesModule?.executeAbility === "function") return await abilitiesModule.executeAbility(ability, input);
		logFallbackWarning();
	} catch (error) {
		console.error(error);
		if (!shouldFallbackToRest(error)) throw error;
		logFallbackWarning();
	}
	const method = options?.method ?? "POST";
	return await (0, import_api_fetch.default)({
		...buildFetchOptions(ability, input, method),
		...options?.signal ? { signal: options.signal } : {}
	});
}

// src/utils/blocks.ts
/**
* Collection of block utilities.
*/
/**
* WordPress dependencies
*/
/**
* Recursively flattens a block tree into a flat array.
*
* @template T Block type extending BlockWithContent.
* @param {T[]} blocks The top-level blocks array.
* @return {T[]} A flat array of all blocks including inner blocks.
*/
function flattenBlocks(blocks) {
	return blocks.reduce((acc, block) => {
		acc.push(block);
		if (block.innerBlocks?.length) acc.push(...flattenBlocks(block.innerBlocks));
		return acc;
	}, []);
}
/**
* Replaces a block with a placeholder in the content.
*
* @param {string} content     The content to replace the block in.
* @param {string} clientId    The client ID of the block to replace.
* @param {string} placeholder The placeholder to replace the block with.
* @return {string} The content with the block replaced by the placeholder.
*/
function replaceBlockWithPlaceholder(content, clientId, placeholder) {
	const block = (0, import_data.select)(import_block_editor.store)["getBlock"](clientId);
	if (!block) return content;
	const serializedBlock = (0, import_blocks.serialize)([block]);
	if (!serializedBlock || !content.includes(serializedBlock)) return content;
	const flatBlocks = flattenBlocks((0, import_data.select)(import_block_editor.store)["getBlocks"]() ?? []);
	let targetOccurrence = 1;
	let matchCount = 0;
	for (const flatBlock of flatBlocks) {
		if ((0, import_blocks.serialize)(flatBlock) !== serializedBlock) continue;
		matchCount += 1;
		if (flatBlock.clientId === clientId) {
			targetOccurrence = matchCount;
			break;
		}
	}
	let occurrence = 0;
	let fromIndex = 0;
	while (true) {
		const index = content.indexOf(serializedBlock, fromIndex);
		if (index === -1) return content;
		occurrence += 1;
		if (occurrence === targetOccurrence) return content.slice(0, index) + placeholder + content.slice(index + serializedBlock.length);
		fromIndex = index + serializedBlock.length;
	}
}

// src/utils/generate-alt-text.ts
/**
* WordPress dependencies
*/
/**
* Internal dependencies
*/
const IMAGE_PLACEHOLDER = "[[IMAGE_GOES_HERE]]";
/**
* Builds a human-readable image block meta string from block attributes.
*
* @param {ImageBlockMetaData} meta The block meta data.
* @return {string} A description of how the image block is used.
*/
function buildImageBlockMeta(meta) {
	const parts = [];
	if (meta.linkDestination && meta.linkDestination !== "none") {
		parts.push("In the WordPress editor this image block is hyperlinked.");
		if (meta.href) parts.push(`Link URL: ${meta.href}`);
		parts.push(`Link destination setting: ${meta.linkDestination}`);
		if (meta.linkTarget === "_blank") parts.push("Link opens in a new tab.");
		parts.push("When the image is the only content inside the link, alternative text should describe the link purpose or destination (not a visual description of the image).", "If visible text in the same link already describes that purpose, respond with exactly [[DECORATIVE_ALT]] for empty alternative text.");
	} else parts.push("Image is not linked.");
	if (meta.caption && typeof meta.caption === "string") {
		const plainCaption = meta.caption.replace(/<[^>]+>/g, "").trim();
		if (plainCaption) parts.push(`Image has a visible caption: "${plainCaption}"`);
	}
	return parts.join("\n");
}
/**
* Generates alt text for an image using the AI ability.
*
* @param {number|undefined}             attachmentId       The attachment ID.
* @param {string|undefined}             imageUrl           The image URL (fallback if no attachment ID).
* @param {string|undefined}             content            The content of the post.
* @param {string|undefined}             clientId           The client ID of the current image block.
* @param {ImageBlockMetaData|undefined} imageBlockMetaData Data about how the image block is used.
* @return {Promise<AltTextGenerationResult>} The generated alt text result.
*/
async function generateAltText(attachmentId, imageUrl, content, clientId, imageBlockMetaData) {
	const params = {};
	if (attachmentId) params.attachment_id = attachmentId;
	else if (imageUrl) params.image_url = imageUrl;
	else throw new Error((0, import_i18n.__)("No image available to generate alt text for.", "ai"));
	if (content) params.context = clientId !== void 0 ? replaceBlockWithPlaceholder(content, clientId, IMAGE_PLACEHOLDER) : content;
	if (imageBlockMetaData) params.image_meta = buildImageBlockMeta(imageBlockMetaData);
	const response = await runAbility("ai/alt-text-generation", params);
	if (response && typeof response === "object" && "alt_text" in response) {
		const data = response;
		return {
			alt_text: data["alt_text"],
			is_decorative: data["is_decorative"]
		};
	}
	throw new Error((0, import_i18n.__)("Failed to generate alt text.", "ai"));
}

// src/utils/provider-status.ts
/**
* Provider status utilities.
*/
/**
* WordPress dependencies
*/

// src/experiments/alt-text-generation/components/AltTextControls.tsx
/**
* Alt text generation controls for the image block inspector.
*/
/**
* WordPress dependencies
*/
/**
* Returns the appropriate button label based on state.
*
* @param {boolean} hasExistingAlt Whether the image has existing alt text.
* @param {boolean} isGenerating   Whether alt text is currently being generated.
* @return {string} The button label.
*/
function getButtonLabel(hasExistingAlt, isGenerating) {
	if (isGenerating) return (0, import_i18n.__)("Generating…", "ai");
	if (hasExistingAlt) return (0, import_i18n.__)("Regenerate Alt Text", "ai");
	return (0, import_i18n.__)("Generate Alt Text", "ai");
}

// src/experiments/alt-text-generation/components/MediaEditorAltTextControl.tsx
/**
* Alt text generation control for Gutenberg's experimental Media Editor.
*/
/**
* WordPress dependencies
*/
/**
* Internal dependencies
*/
/**
* MediaEditorAltTextControl component.
*
* Replaces the core `alt_text` field to add a generate/regenerate button.
*
* @param {DataFormControlProps<MediaEditorAttachment>}             props                     The DataForm control props.
* @param {MediaEditorAttachment}                                   props.data                The attachment record.
* @param {Object}                                                  props.field               The normalized field definition.
* @param {DataFormControlProps<MediaEditorAttachment>['onChange']} props.onChange            Callback to update the attachment record.
* @param {boolean}                                                 props.hideLabelFromVision Whether to visually hide the textarea label.
* @return {React.JSX.Element|null} The control.
*/
function MediaEditorAltTextControl({ data, field, onChange, hideLabelFromVision }) {
	const { id: attachmentId, alt_text: currentAlt, source_url: imageUrl } = data || {};
	const [isGenerating, setIsGenerating] = (0, import_element.useState)(false);
	const [showDecorativeNotice, setShowDecorativeNotice] = (0, import_element.useState)(false);
	const [error, setError] = (0, import_element.useState)(null);
	const generateButtonRef = (0, import_element.useRef)(null);
	const hasExistingAlt = typeof currentAlt === "string" && currentAlt.trim().length > 0;
	const canGenerate = !!attachmentId || !!imageUrl;
	const isDisabled = field.isDisabled?.({
		item: data,
		field
	}) ?? false;
	/**
	* Handles the generate/regenerate button click.
	* Writes the returned suggestion directly into the textarea.
	*/
	const handleGenerate = async () => {
		setIsGenerating(true);
		setShowDecorativeNotice(false);
		setError(null);
		try {
			const result = await generateAltText(attachmentId, imageUrl);
			if (result.is_decorative) {
				onChange({ alt_text: "" });
				setShowDecorativeNotice(true);
			} else onChange({ alt_text: result.alt_text });
		} catch (err) {
			setError(err?.message || (0, import_i18n.__)("An error occurred while generating alt text.", "ai"));
		} finally {
			setIsGenerating(false);
		}
	};
	return /* @__PURE__ */ (0, import_jsx_runtime.jsxs)("div", {
		className: "ai-alt-text-controls ai-alt-text-controls--media-editor",
		children: [
			/* @__PURE__ */ (0, import_jsx_runtime.jsx)(import_components.TextareaControl, {
				label: field.label,
				help: field.description,
				hideLabelFromVision: !!hideLabelFromVision,
				value: currentAlt || "",
				onChange: (value) => onChange({ alt_text: value }),
				disabled: isDisabled,
				rows: 2
			}),
			showDecorativeNotice && /* @__PURE__ */ (0, import_jsx_runtime.jsx)("div", {
				style: { marginTop: "12px" },
				children: /* @__PURE__ */ (0, import_jsx_runtime.jsx)(import_components.Notice, {
					status: "info",
					isDismissible: false,
					children: (0, import_i18n.__)("This image appears to be decorative. Applying will set an empty alt attribute, which tells screen readers to skip it.", "ai")
				})
			}),
			error && /* @__PURE__ */ (0, import_jsx_runtime.jsx)("div", {
				style: { marginTop: "12px" },
				children: /* @__PURE__ */ (0, import_jsx_runtime.jsx)(import_components.Notice, {
					status: "error",
					onRemove: () => {
						setError(null);
						generateButtonRef.current?.focus();
					},
					children: error
				})
			}),
			canGenerate && /* @__PURE__ */ (0, import_jsx_runtime.jsx)(import_components.Button, {
				ref: generateButtonRef,
				variant: "secondary",
				onClick: handleGenerate,
				disabled: isGenerating || isDisabled,
				style: {
					width: "100%",
					justifyContent: "center",
					marginTop: "8px"
				},
				isBusy: isGenerating,
				icon: update_default,
				__next40pxDefaultSize: true,
				accessibleWhenDisabled: true,
				children: getButtonLabel(hasExistingAlt, isGenerating)
			})
		]
	});
}

// packages/alt-text-field/src/index.tsx
/**
* The JavaScript parts of the attachment `alt_text` field: the `@ai/alt-text-field` script module.
*
* @see includes/Experiments/Alt_Text_Generation/Alt_Text_Generation.php
*/
/**
* Internal dependencies
*/
var src_default = { alt_text: { Edit: MediaEditorAltTextControl } };

export { src_default as default };
//# sourceMappingURL=index.js.map

from adapters.base import BaseAIAdapter


class StableDiffusionAdapter(BaseAIAdapter):

    def __init__(self):
        self.pipeline = None
        self.loaded_model = None

    def load_model(self, model_identifier: str):

        import torch
        from diffusers import StableDiffusionPipeline

        if self.pipeline and self.loaded_model == model_identifier:
            return

        device = "cuda" if torch.cuda.is_available() else "cpu"
        dtype = torch.float16 if device == "cuda" else torch.float32

        print(f"Loading {model_identifier} on {device}")

        self.pipeline = StableDiffusionPipeline.from_pretrained(
            model_identifier,
            torch_dtype=dtype,
            use_safetensors=True,
            safety_checker=None
        )

        # VRAM-optimalisatie voor de GTX 1650
        self.pipeline.enable_attention_slicing("max")
        self.pipeline.enable_vae_slicing()

        if device == "cuda":
            self.pipeline.enable_model_cpu_offload()
        else:
            self.pipeline.to(device)

        self.loaded_model = model_identifier

        print("Stable Diffusion 1.5 loaded!")

    def generate(self, model, capability, inputs, configuration):

        import base64
        import io
        import torch

        if capability != "text-to-image":
            raise ValueError(f"Unsupported capability: {capability}")

        prompt = inputs.get("prompt") or inputs.get("text")

        if not prompt:
            raise ValueError("Prompt ontbreekt")

        model_identifier = model.get("model_identifier")

        if not model_identifier:
            model_identifier = "stable-diffusion-v1-5/stable-diffusion-v1-5"

        self.load_model(model_identifier)

        width = min(int(configuration.get("width", 512)), 512)
        height = min(int(configuration.get("height", 512)), 512)
        steps = min(int(configuration.get("steps", 15)), 20)

        with torch.inference_mode():
            result = self.pipeline(
                prompt=prompt,
                negative_prompt=configuration.get("negative_prompt"),
                num_inference_steps=steps,
                guidance_scale=float(configuration.get("guidance_scale", 7.5)),
                width=width,
                height=height
            )

        image = result.images[0]

        buffer = io.BytesIO()
        image.save(buffer, format="PNG")

        encoded_image = base64.b64encode(
            buffer.getvalue()
        ).decode("utf-8")

        return {
            "image": {
                "type": "image",
                "format": "png",
                "data": encoded_image,
                "prompt": prompt,
                "model": model_identifier
            }
        }


from adapters.stable_diffusion import StableDiffusionAdapter
from adapters.mock_image import MockImageAdapter


class AdapterRegistry:

    def __init__(self):
        self.adapters = {
            "stable_diffusion": StableDiffusionAdapter(),
            "mock_image": MockImageAdapter()
        }

    def get_adapter(self, adapter_key: str):

        adapter = self.adapters.get(adapter_key)

        if adapter is None:
            raise ValueError(
                f"Geen adapter gevonden voor: {adapter_key}"
            )

        return adapter

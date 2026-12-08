from abc import ABC, abstractmethod


class BaseAIAdapter(ABC):

    @abstractmethod
    def generate(
        self,
        model: dict,
        capability: str,
        inputs: dict,
        configuration: dict
    ) -> dict:
        pass

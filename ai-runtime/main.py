from fastapi import FastAPI, HTTPException
from pydantic import BaseModel, Field

from adapters.registry import AdapterRegistry


app = FastAPI(
    title="Framework AI Runtime",
    description="Python AI service for Framework AI Summa ICT",
    version="2.0.0"
)

registry = AdapterRegistry()


class GenerateRequest(BaseModel):
    model: dict
    capability: str
    inputs: dict = Field(default_factory=dict)
    configuration: dict = Field(default_factory=dict)


@app.get("/")
def home():
    return {
        "application": "Framework AI Runtime",
        "status": "online",
        "version": "2.0.0"
    }


@app.get("/health")
def health():
    return {
        "status": "healthy",
        "ai_engine": "adapter_system",
        "registered_adapters": list(registry.adapters.keys())
    }


@app.post("/generate")
def generate(request: GenerateRequest):

    try:
        adapter_key = request.model.get("adapter_key")

        if not adapter_key:
            raise HTTPException(
                status_code=400,
                detail="Model heeft geen adapter_key"
            )

        adapter = registry.get_adapter(adapter_key)

        outputs = adapter.generate(
            model=request.model,
            capability=request.capability,
            inputs=request.inputs,
            configuration=request.configuration
        )

        return {
            "outputs": outputs
        }

    except HTTPException:
        raise

    except ValueError as error:
        raise HTTPException(
            status_code=400,
            detail=str(error)
        )

    except Exception as error:
        raise HTTPException(
            status_code=500,
            detail=str(error)
        )


import base64
import struct
import zlib

from adapters.base import BaseAIAdapter


class MockImageAdapter(BaseAIAdapter):

    def generate(self, model, capability, inputs, configuration):

        if capability != "text-to-image":
            raise ValueError("Deze testadapter ondersteunt alleen text-to-image.")

        prompt = inputs.get("prompt") or inputs.get("text")

        if not prompt:
            raise ValueError("Prompt ontbreekt.")

        width = 512
        height = 512

        # Maak een eenvoudige PNG-afbeelding met een kleurverloop.
        raw_data = bytearray()

        for y in range(height):
            raw_data.append(0)

            for x in range(width):
                red = int(40 + (x / width) * 150)
                green = int(70 + (y / height) * 100)
                blue = 180

                raw_data.extend([red, green, blue])

        def png_chunk(chunk_type, data):
            chunk = chunk_type + data
            return (
                struct.pack(">I", len(data))
                + chunk
                + struct.pack(">I", zlib.crc32(chunk) & 0xffffffff)
            )

        png = (
            b"\x89PNG\r\n\x1a\n"
            + png_chunk(
                b"IHDR",
                struct.pack(">2I5B", width, height, 8, 2, 0, 0, 0)
            )
            + png_chunk(b"IDAT", zlib.compress(bytes(raw_data)))
            + png_chunk(b"IEND", b"")
        )

        encoded_image = base64.b64encode(png).decode("utf-8")

        return {
            "image": {
                "type": "image",
                "format": "png",
                "data": encoded_image,
                "prompt": prompt,
                "model": model.get("model_identifier"),
                "test": True
            }
        }
